<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class CategoryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Category List
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        $categories = Category::with('parent')
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view(
            'admin.categories.index',
            compact('categories')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Create Category Form
    |--------------------------------------------------------------------------
    */

    public function create(): View
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->where('status', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.categories.create',
            compact('categories')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Category
    |--------------------------------------------------------------------------
    */

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:categories,name',
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                'unique:categories,slug',
            ],

            'parent_id' => [
                'nullable',
                'exists:categories,id',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'color' => [
                'nullable',
                'string',
                'max:20',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'status' => [
                'required',
                'boolean',
            ],

            'is_featured' => [
                'required',
                'boolean',
            ],
        ]);

        $slug = $this->makeUniqueSlug(
            $validated['slug'] ?? null,
            $validated['name']
        );

        $imagePath = null;

        try {
            if ($request->hasFile('image')) {
                $imagePath = $this->processCategoryImage(
                    $request->file('image')
                );
            }

            Category::create([
                'admin_id' => auth('admin')->id(),

                'parent_id' =>
                    $validated['parent_id'] ?? null,

                'name' =>
                    $validated['name'],

                'slug' =>
                    $slug,

                'description' =>
                    $validated['description'] ?? null,

                'image' =>
                    $imagePath,

                'color' =>
                    $validated['color'] ?? '#17395d',

                'sort_order' =>
                    $validated['sort_order'] ?? 0,

                'status' =>
                    (bool) $validated['status'],

                'is_featured' =>
                    (bool) $validated['is_featured'],
            ]);
        } catch (\Throwable $exception) {
            if ($imagePath) {
                $this->deleteCategoryImage($imagePath);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'image' => $exception->getMessage(),
                ]);
        }

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Category created successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Category Form
    |--------------------------------------------------------------------------
    */

    public function edit(Category $category): View
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->where('status', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.categories.edit',
            compact('category', 'categories')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Category
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Category $category
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:categories,name,' . $category->id,
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                'unique:categories,slug,' . $category->id,
            ],

            'parent_id' => [
                'nullable',
                'exists:categories,id',
                'not_in:' . $category->id,
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'color' => [
                'nullable',
                'string',
                'max:20',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'status' => [
                'required',
                'boolean',
            ],

            'is_featured' => [
                'required',
                'boolean',
            ],
        ]);

        $slug = $this->makeUniqueSlug(
            $validated['slug'] ?? null,
            $validated['name'],
            $category->id
        );

        $oldImagePath = $category->image;
        $newImagePath = null;

        try {
            if ($request->hasFile('image')) {
                $newImagePath = $this->processCategoryImage(
                    $request->file('image')
                );
            }

            $category->update([
                'parent_id' =>
                    $validated['parent_id'] ?? null,

                'name' =>
                    $validated['name'],

                'slug' =>
                    $slug,

                'description' =>
                    $validated['description'] ?? null,

                'image' =>
                    $newImagePath ?: $oldImagePath,

                'color' =>
                    $validated['color'] ?? '#17395d',

                'sort_order' =>
                    $validated['sort_order'] ?? 0,

                'status' =>
                    (bool) $validated['status'],

                'is_featured' =>
                    (bool) $validated['is_featured'],
            ]);

            if ($newImagePath && $oldImagePath) {
                $this->deleteCategoryImage($oldImagePath);
            }
        } catch (\Throwable $exception) {
            if ($newImagePath) {
                $this->deleteCategoryImage($newImagePath);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'image' => $exception->getMessage(),
                ]);
        }

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Category updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Category
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Category $category
    ): RedirectResponse {
        if ($category->children()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with(
                    'error',
                    'This category cannot be deleted because it has child categories.'
                );
        }

        if ($category->products()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with(
                    'error',
                    'This category cannot be deleted because it contains products.'
                );
        }

        $imagePath = $category->image;

        $category->delete();

        if ($imagePath) {
            $this->deleteCategoryImage($imagePath);
        }

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Category deleted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Generate Unique Slug
    |--------------------------------------------------------------------------
    */

    private function makeUniqueSlug(
        ?string $requestedSlug,
        string $name,
        ?int $ignoreCategoryId = null
    ): string {
        $baseSlug = Str::slug(
            $requestedSlug ?: $name
        );

        if ($baseSlug === '') {
            $baseSlug = 'category';
        }

        $slug = $baseSlug;
        $number = 1;

        while (
            Category::query()
                ->where('slug', $slug)
                ->when(
                    $ignoreCategoryId,
                    function ($query) use ($ignoreCategoryId) {
                        $query->where(
                            'id',
                            '!=',
                            $ignoreCategoryId
                        );
                    }
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $number;
            $number++;
        }

        return $slug;
    }

    /*
    |--------------------------------------------------------------------------
    | Process Category Image
    |--------------------------------------------------------------------------
    | Save location:
    | public/images/categories/category-name-random.webp
    |
    | Database value:
    | images/categories/category-name-random.webp
    |--------------------------------------------------------------------------
    */

    private function processCategoryImage(
        $uploadedFile
    ): string {
        if (!function_exists('imagewebp')) {
            throw new RuntimeException(
                'PHP GD extension with WebP support is required.'
            );
        }

        $imageInfo = @getimagesize(
            $uploadedFile->getRealPath()
        );

        if (!$imageInfo || empty($imageInfo['mime'])) {
            throw new RuntimeException(
                'The uploaded image is invalid.'
            );
        }

        $sourceImage = $this->createImageResource(
            $uploadedFile->getRealPath(),
            $imageInfo['mime']
        );

        if (!$sourceImage) {
            throw new RuntimeException(
                'The image could not be processed.'
            );
        }

        $destinationDirectory = public_path(
            'images/categories'
        );

        if (
            !is_dir($destinationDirectory) &&
            !mkdir(
                $destinationDirectory,
                0755,
                true
            ) &&
            !is_dir($destinationDirectory)
        ) {
            imagedestroy($sourceImage);

            throw new RuntimeException(
                'Category image directory could not be created.'
            );
        }

        $originalWidth = imagesx($sourceImage);
        $originalHeight = imagesy($sourceImage);

        $maxWidth = 1200;
        $maxHeight = 1200;

        [$newWidth, $newHeight] =
            $this->calculateImageDimensions(
                $originalWidth,
                $originalHeight,
                $maxWidth,
                $maxHeight
            );

        $processedImage = $this->resizeImage(
            $sourceImage,
            $newWidth,
            $newHeight,
            $imageInfo['mime']
        );

        imagedestroy($sourceImage);

        $baseName = Str::slug(
            pathinfo(
                $uploadedFile->getClientOriginalName(),
                PATHINFO_FILENAME
            )
        );

        if ($baseName === '') {
            $baseName = 'category';
        }

        $fileName =
            $baseName . '-' . Str::lower(Str::random(10)) . '.webp';

        $absolutePath =
            $destinationDirectory . DIRECTORY_SEPARATOR . $fileName;

        $maximumBytes = 100 * 1024;

        $qualityLevels = [
            82,
            76,
            70,
            64,
            58,
            52,
            46,
            40,
            34,
            28,
        ];

        foreach ($qualityLevels as $quality) {
            imagewebp(
                $processedImage,
                $absolutePath,
                $quality
            );

            clearstatcache(true, $absolutePath);

            if (
                file_exists($absolutePath) &&
                filesize($absolutePath) <= $maximumBytes
            ) {
                imagedestroy($processedImage);

                return 'images/categories/' . $fileName;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Still over 100 KB: progressively resize smaller
        |--------------------------------------------------------------------------
        */

        $currentImage = $processedImage;

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $smallerWidth = max(
                250,
                (int) round(imagesx($currentImage) * 0.85)
            );

            $smallerHeight = max(
                250,
                (int) round(imagesy($currentImage) * 0.85)
            );

            $smallerImage = $this->resizeImage(
                $currentImage,
                $smallerWidth,
                $smallerHeight,
                'image/webp'
            );

            if ($currentImage !== $processedImage) {
                imagedestroy($currentImage);
            }

            $currentImage = $smallerImage;

            imagewebp(
                $currentImage,
                $absolutePath,
                40
            );

            clearstatcache(true, $absolutePath);

            if (
                file_exists($absolutePath) &&
                filesize($absolutePath) <= $maximumBytes
            ) {
                imagedestroy($currentImage);
                imagedestroy($processedImage);

                return 'images/categories/' . $fileName;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Save final optimized WebP even if a highly detailed image remains
        | slightly above 100 KB.
        |--------------------------------------------------------------------------
        */

        imagewebp(
            $currentImage,
            $absolutePath,
            30
        );

        if ($currentImage !== $processedImage) {
            imagedestroy($currentImage);
        }

        imagedestroy($processedImage);

        if (!file_exists($absolutePath)) {
            throw new RuntimeException(
                'The category image could not be saved.'
            );
        }

        return 'images/categories/' . $fileName;
    }

    /*
    |--------------------------------------------------------------------------
    | Create GD Image Resource
    |--------------------------------------------------------------------------
    */

    private function createImageResource(
        string $path,
        string $mime
    ) {
        return match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => @imagecreatefromwebp($path),

            default => false,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Calculate Resize Dimensions
    |--------------------------------------------------------------------------
    */

    private function calculateImageDimensions(
        int $width,
        int $height,
        int $maxWidth,
        int $maxHeight
    ): array {
        if (
            $width <= $maxWidth &&
            $height <= $maxHeight
        ) {
            return [$width, $height];
        }

        $ratio = min(
            $maxWidth / $width,
            $maxHeight / $height
        );

        return [
            max(1, (int) round($width * $ratio)),
            max(1, (int) round($height * $ratio)),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Resize Image
    |--------------------------------------------------------------------------
    */

    private function resizeImage(
        $sourceImage,
        int $width,
        int $height,
        string $mime
    ) {
        $newImage = imagecreatetruecolor(
            $width,
            $height
        );

        if (!$newImage) {
            throw new RuntimeException(
                'Image memory could not be allocated.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Preserve transparency
        |--------------------------------------------------------------------------
        */

        imagealphablending($newImage, false);
        imagesavealpha($newImage, true);

        $transparent = imagecolorallocatealpha(
            $newImage,
            0,
            0,
            0,
            127
        );

        imagefilledrectangle(
            $newImage,
            0,
            0,
            $width,
            $height,
            $transparent
        );

        imagecopyresampled(
            $newImage,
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

        return $newImage;
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Category Image
    |--------------------------------------------------------------------------
    */

    private function deleteCategoryImage(
        ?string $imagePath
    ): void {
        if (!$imagePath) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Delete new public/images path
        |--------------------------------------------------------------------------
        */

        $publicFile = public_path(
            ltrim($imagePath, '/')
        );

        if (
            file_exists($publicFile) &&
            is_file($publicFile)
        ) {
            @unlink($publicFile);
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Compatibility: delete older storage path
        |--------------------------------------------------------------------------
        */

        $oldStorageFile = storage_path(
            'app/public/' . ltrim($imagePath, '/')
        );

        if (
            file_exists($oldStorageFile) &&
            is_file($oldStorageFile)
        ) {
            @unlink($oldStorageFile);
        }
    }
}
