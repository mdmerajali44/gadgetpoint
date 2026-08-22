<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->where(function ($productQuery) use ($search) {
                $productQuery
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('brand_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->stock === 'in_stock') {
            $query->whereColumn('stock_quantity', '>', 'low_stock_quantity');
        } elseif ($request->stock === 'low_stock') {
            $query
                ->where('stock_quantity', '>', 0)
                ->whereColumn('stock_quantity', '<=', 'low_stock_quantity');
        } elseif ($request->stock === 'out_of_stock') {
            $query->where('stock_quantity', '<=', 0);
        }

        $products = $query->latest()->paginate(15);

        $publishedCount = Product::where('status', 'published')->count();
        $draftCount = Product::where('status', 'draft')->count();
        $lowStockCount = Product::where('stock_quantity', '>', 0)
            ->whereColumn('stock_quantity', '<=', 'low_stock_quantity')
            ->count();

        $categories = Category::where('status', 1)
            ->orderBy('name')
            ->get();

        return view('admin.products.index', compact(
            'products',
            'categories',
            'publishedCount',
            'draftCount',
            'lowStockCount'
        ));
    }

    public function create()
    {
        $categories = Category::where('status', 1)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->productRules());

        $slug = $this->makeUniqueSlug(
            $validated['slug'] ?? null,
            $validated['name']
        );

        $imagePath = null;
        $galleryImagePaths = [];
        $manualPath = null;

        try {
            if ($request->hasFile('image')) {
                $imagePath = $this->saveProductImageAsWebp(
                    $request->file('image'),
                    $validated['name']
                );
            }

            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $galleryImage) {
                    if ($galleryImage) {
                        $galleryImagePaths[] = $this->saveProductImageAsWebp(
                            $galleryImage,
                            $validated['name']
                        );
                    }
                }
            }

            if ($request->hasFile('user_manual')) {
                $manualPath = $request->file('user_manual')
                    ->store('product-manuals', 'public');
            }

            $status = $this->resolveStatus($validated);
            $publishedAt = $this->resolvePublishedAt($validated, $status);

            $productData = $this->productData(
                $validated,
                $request,
                $slug,
                $imagePath,
                $galleryImagePaths,
                $manualPath,
                $status,
                $publishedAt
            );

            $productData['admin_id'] = auth('admin')->id();

            Product::create($productData);
        } catch (\Throwable $exception) {
            $this->deletePublicImage($imagePath);

            foreach ($galleryImagePaths as $galleryImagePath) {
                $this->deletePublicImage($galleryImagePath);
            }

            if ($manualPath) {
                Storage::disk('public')->delete($manualPath);
            }

            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        $message = $status === 'draft'
            ? 'Product saved as draft successfully.'
            : 'Product published successfully.';

        return redirect()
            ->route('admin.products.index')
            ->with('success', $message);
    }

    public function edit(Product $product)
    {
        $categories = Category::where('status', 1)
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate($this->productRules($product->id));

        $slug = $this->makeUniqueSlug(
            $validated['slug'] ?? null,
            $validated['name'],
            $product->id
        );

        $oldImage = $product->image;
        $oldGalleryImages = $product->gallery_images ?? [];
        $oldManual = $product->user_manual;
        $imagePath = $oldImage;
        $galleryImagePaths = $oldGalleryImages;
        $manualPath = $oldManual;
        $newImageUploaded = false;
        $newGalleryImagePaths = [];
        $replacedOldGalleryImages = [];
        $newManualUploaded = false;

        try {
            if ($request->hasFile('image')) {
                $imagePath = $this->saveProductImageAsWebp(
                    $request->file('image'),
                    $validated['name']
                );
                $newImageUploaded = true;
            }

            for ($index = 0; $index < 4; $index++) {
                $galleryImage = $request->file("gallery_images.{$index}");

                if (!$galleryImage || !$galleryImage->isValid()) {
                    continue;
                }

                $newGalleryPath = $this->saveProductImageAsWebp(
                    $galleryImage,
                    $validated['name'] . '-gallery-' . ($index + 1)
                );

                $newGalleryImagePaths[] = $newGalleryPath;

                if (!empty($galleryImagePaths[$index])) {
                    $replacedOldGalleryImages[] = $galleryImagePaths[$index];
                }

                $galleryImagePaths[$index] = $newGalleryPath;
            }

            $galleryImagePaths = array_values(array_filter($galleryImagePaths));

            if ($request->hasFile('user_manual')) {
                $manualPath = $request->file('user_manual')
                    ->store('product-manuals', 'public');
                $newManualUploaded = true;
            }

            $status = $this->resolveStatus($validated);
            $publishedAt = $this->resolvePublishedAt($validated, $status);

            $product->update($this->productData(
                $validated,
                $request,
                $slug,
                $imagePath,
                $galleryImagePaths,
                $manualPath,
                $status,
                $publishedAt
            ));

            if ($newImageUploaded && $oldImage !== $imagePath) {
                $this->deletePublicImage($oldImage);
            }

            foreach ($replacedOldGalleryImages as $replacedOldGalleryImage) {
                $this->deletePublicImage($replacedOldGalleryImage);
            }

            if ($newManualUploaded && $oldManual !== $manualPath) {
                Storage::disk('public')->delete($oldManual);
            }
        } catch (\Throwable $exception) {
            if ($newImageUploaded) {
                $this->deletePublicImage($imagePath);
            }

            foreach ($newGalleryImagePaths as $newGalleryImagePath) {
                $this->deletePublicImage($newGalleryImagePath);
            }

            if ($newManualUploaded) {
                Storage::disk('public')->delete($manualPath);
            }

            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Keep the file paths before deleting the database record.
        $mainImage = $product->image;
        $galleryImages = is_array($product->gallery_images)
            ? $product->gallery_images
            : [];
        $manualPath = $product->user_manual;

        try {
            // Delete the database record first. If this fails, files remain safe.
            $product->delete();

            // Delete the main image from public/images/products.
            $this->deletePublicImage($mainImage);

            // Delete every gallery image from public/images/products.
            foreach ($galleryImages as $galleryImage) {
                $this->deletePublicImage($galleryImage);
            }

            // Delete the PDF manual from storage/app/public/product-manuals.
            if ($manualPath) {
                Storage::disk('public')->delete($manualPath);
            }
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Product could not be deleted. Please try again.');
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product and all related files deleted successfully.');
    }

    private function productRules(?int $productId = null): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
            ],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($productId),
            ],
            'brand_name' => ['required', 'string', 'max:255'],
            'model_number' => ['nullable', 'string', 'max:255'],
            'tags' => ['nullable', 'string', 'max:1000'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'regular_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lte:regular_price'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'low_stock_quantity' => ['nullable', 'integer', 'min:0'],
            'stock_status' => ['required', 'in:in_stock,out_of_stock,pre_order'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery_images' => ['nullable', 'array', 'max:4'],
            'gallery_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'short_description' => ['nullable', 'string', 'max:160'],
            'description' => ['required', 'string'],
            'color' => ['nullable', 'string', 'max:100'],
            'warranty' => ['nullable', 'string', 'max:255'],
            'return_policy' => ['nullable', 'string', 'max:255'],
            'weight' => ['nullable', 'string', 'max:100'],
            'dimensions' => ['nullable', 'string', 'max:255'],
            'material' => ['nullable', 'string', 'max:255'],
            'country_of_origin' => ['nullable', 'string', 'max:255'],
            'operating_system' => ['nullable', 'string', 'max:255'],
            'connectivity' => ['nullable', 'string', 'max:255'],
            'battery_capacity' => ['nullable', 'string', 'max:255'],
            'charging_time' => ['nullable', 'string', 'max:255'],
            'bluetooth_version' => ['nullable', 'string', 'max:255'],
            'power_source' => ['nullable', 'string', 'max:255'],
            'mobile_specifications' => ['nullable', 'array'],
            'mobile_specifications.*' => ['nullable', 'string', 'max:1000'],
            'additional_specifications' => ['nullable', 'string'],
            'video_link' => ['nullable', 'url', 'max:1000'],
            'user_manual' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'product_highlight' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:draft,published,inactive'],
            'is_featured' => ['nullable', 'boolean'],
            'publish_type' => ['nullable', 'in:now,schedule'],
            'published_at' => ['nullable', 'date', 'required_if:publish_type,schedule'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'meta_keywords' => ['nullable', 'string', 'max:1000'],
            'submit_action' => ['required', 'in:publish,draft'],
        ];
    }

    private function productData(
        array $validated,
        Request $request,
        string $slug,
        ?string $imagePath,
        array $galleryImagePaths,
        ?string $manualPath,
        string $status,
        $publishedAt
    ): array {
        return [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'sku' => strtoupper($validated['sku']),
            'brand_name' => $validated['brand_name'],
            'model_number' => $validated['model_number'] ?? null,
            'tags' => $validated['tags'] ?? null,
            'purchase_price' => $validated['purchase_price'] ?? 0,
            'regular_price' => $validated['regular_price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'stock_quantity' => $validated['stock_quantity'],
            'low_stock_quantity' => $validated['low_stock_quantity'] ?? 5,
            'stock_status' => $validated['stock_status'],
            'image' => $imagePath,
            'gallery_images' => $galleryImagePaths,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'],
            'color' => $validated['color'] ?? null,
            'warranty' => $validated['warranty'] ?? null,
            'return_policy' => $validated['return_policy'] ?? null,
            'weight' => $validated['weight'] ?? null,
            'dimensions' => $validated['dimensions'] ?? null,
            'material' => $validated['material'] ?? null,
            'country_of_origin' => $validated['country_of_origin'] ?? null,
            'operating_system' => $validated['operating_system'] ?? null,
            'connectivity' => $validated['connectivity'] ?? null,
            'battery_capacity' => $validated['battery_capacity'] ?? null,
            'charging_time' => $validated['charging_time'] ?? null,
            'bluetooth_version' => $validated['bluetooth_version'] ?? null,
            'power_source' => $validated['power_source'] ?? null,
            'mobile_specifications' => array_filter(
                $validated['mobile_specifications'] ?? [],
                static fn ($value) => $value !== null && $value !== ''
            ) ?: null,
            'additional_specifications' => $validated['additional_specifications'] ?? null,
            'video_link' => $validated['video_link'] ?? null,
            'user_manual' => $manualPath,
            'product_highlight' => $validated['product_highlight'] ?? null,
            'status' => $status,
            'is_featured' => $request->boolean('is_featured'),
            'publish_type' => $validated['publish_type'] ?? 'now',
            'published_at' => $publishedAt,
            'seo_title' => $validated['seo_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] ?? null,
        ];
    }

    private function resolveStatus(array $validated): string
    {
        if ($validated['submit_action'] === 'draft') {
            return 'draft';
        }

        return ($validated['status'] ?? 'published') === 'inactive'
            ? 'inactive'
            : 'published';
    }

    private function resolvePublishedAt(array $validated, string $status)
    {
        if ($status !== 'published') {
            return null;
        }

        return ($validated['publish_type'] ?? 'now') === 'schedule'
            ? $validated['published_at']
            : now();
    }

    private function makeUniqueSlug(
        ?string $requestedSlug,
        string $productName,
        ?int $ignoreProductId = null
    ): string {
        $baseSlug = Str::slug($requestedSlug ?: $productName) ?: 'product';
        $slug = $baseSlug;
        $number = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreProductId, fn ($query) => $query->where('id', '!=', $ignoreProductId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $number;
            $number++;
        }

        return $slug;
    }

    private function saveProductImageAsWebp($uploadedFile, string $productName): string
    {
        if (!extension_loaded('gd') || !function_exists('imagewebp')) {
            throw new RuntimeException(
                'PHP GD extension with WebP support is required.'
            );
        }

        $uploadDirectory = public_path('images/products');

        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
            throw new RuntimeException('Unable to create product image directory.');
        }

        $baseName = Str::slug($productName) ?: 'product';
        $fileName = $baseName . '.webp';
        $counter = 1;

        while (file_exists($uploadDirectory . DIRECTORY_SEPARATOR . $fileName)) {
            $fileName = $baseName . '-' . $counter . '.webp';
            $counter++;
        }

        $absolutePath = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;
        $sourcePath = $uploadedFile->getRealPath();
        $mimeType = $uploadedFile->getMimeType();

        $sourceImage = match ($mimeType) {
            'image/jpeg' => imagecreatefromjpeg($sourcePath),
            'image/png' => imagecreatefrompng($sourcePath),
            'image/webp' => imagecreatefromwebp($sourcePath),
            default => false,
        };

        if ($sourceImage === false) {
            throw new RuntimeException('The uploaded image could not be processed.');
        }

        $originalWidth = imagesx($sourceImage);
        $originalHeight = imagesy($sourceImage);
        $maxDimension = 1400;
        $scale = min(1, $maxDimension / max($originalWidth, $originalHeight));
        $width = max(1, (int) round($originalWidth * $scale));
        $height = max(1, (int) round($originalHeight * $scale));

        $workingImage = $this->resizeProductImage($sourceImage, $width, $height);
        imagedestroy($sourceImage);

        $maxBytes = 100 * 1024;

        while (true) {
            for ($quality = 82; $quality >= 22; $quality -= 5) {
                imagewebp($workingImage, $absolutePath, $quality);
                clearstatcache(true, $absolutePath);

                if (is_file($absolutePath) && filesize($absolutePath) <= $maxBytes) {
                    imagedestroy($workingImage);
                    return 'images/products/' . $fileName;
                }
            }

            if ($width <= 320 || $height <= 320) {
                break;
            }

            $width = max(320, (int) round($width * 0.85));
            $height = max(320, (int) round($height * 0.85));
            $smallerImage = $this->resizeProductImage($workingImage, $width, $height);
            imagedestroy($workingImage);
            $workingImage = $smallerImage;
        }

        imagedestroy($workingImage);

        if (is_file($absolutePath)) {
            unlink($absolutePath);
        }

        throw new RuntimeException('Image could not be compressed below 100 KB.');
    }

    private function resizeProductImage($sourceImage, int $width, int $height)
    {
        $resizedImage = imagecreatetruecolor($width, $height);
        imagealphablending($resizedImage, false);
        imagesavealpha($resizedImage, true);

        $transparent = imagecolorallocatealpha($resizedImage, 0, 0, 0, 127);
        imagefilledrectangle($resizedImage, 0, 0, $width, $height, $transparent);

        imagecopyresampled(
            $resizedImage,
            $sourceImage,
            0,
            0,
            0,
            0,
            $width,
            $height,
            imagesx($sourceImage),
            imagesy($sourceImage)
        );

        return $resizedImage;
    }

    private function deletePublicImage(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }

        $absolutePath = public_path(ltrim($relativePath, '/'));

        if (is_file($absolutePath)) {
            unlink($absolutePath);
        }
    }







    
    public function show(Product $product)
    {
        $product->load('category');

        return view('admin.products.show', compact('product'));
    }



}
