<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Frontend Product List
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
{
    /*
    |--------------------------------------------------------------------------
    | Active Categories
    |--------------------------------------------------------------------------
    */

    $categories = Category::query()
        ->where('status', true)
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | Published Products
    |--------------------------------------------------------------------------
    */

    $query = Product::query()
        ->with('category')
        ->withAvg(
            'approvedReviews as average_rating',
            'rating'
        )
        ->withCount(
            'approvedReviews as review_count'
        )
        ->where('status', 'published')
        ->where(function ($query) {
            $query->whereNull('published_at')
                ->orWhere(
                    'published_at',
                    '<=',
                    now()
                );
        });

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */

    if ($request->filled('search')) {
        $search = trim(
            $request->input('search')
        );

        $query->where(function ($query) use ($search) {
            $query->where(
                'name',
                'like',
                "%{$search}%"
            )
            ->orWhere(
                'sku',
                'like',
                "%{$search}%"
            )
            ->orWhere(
                'brand_name',
                'like',
                "%{$search}%"
            );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Category Filter
    |--------------------------------------------------------------------------
    */

    if ($request->filled('category')) {
        $categorySlug = $request->input(
            'category'
        );

        $query->whereHas(
            'category',
            function ($query) use ($categorySlug) {
                $query->where(
                    'slug',
                    $categorySlug
                );
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Sorting
    |--------------------------------------------------------------------------
    */

    switch ($request->input('sort', 'latest')) {
        case 'price_low':
            $query->orderByRaw(
                'COALESCE(sale_price, regular_price) ASC'
            );
            break;

        case 'price_high':
            $query->orderByRaw(
                'COALESCE(sale_price, regular_price) DESC'
            );
            break;

        default:
            $query->latest();
            break;
    }

    $products = $query->get();

    /*
    |--------------------------------------------------------------------------
    | Products Grouped By Category
    |--------------------------------------------------------------------------
    */

    $categoryRows = $categories
        ->map(function ($category) use ($products) {
            return [
                'category' => $category,

                'products' => $products
                    ->where(
                        'category_id',
                        $category->id
                    )
                    ->values(),
            ];
        })
        ->filter(function ($row) {
            return $row['products']->isNotEmpty();
        })
        ->values();

    $productTotal = $products->count();

    return view(
        'products.index',
        compact(
            'categories',
            'categoryRows',
            'productTotal'
        )
    );
}

    /*
    |--------------------------------------------------------------------------
    | Frontend Product Details
    |--------------------------------------------------------------------------
    */

    public function show(string $slug)
    {
        $product = Product::query()
            ->with([
                'category',

                'approvedReviews' => function ($query) {
                    $query->latest();
                },
            ])
            ->withAvg(
                'approvedReviews as average_rating',
                'rating'
            )
            ->withCount(
                'approvedReviews as review_count'
            )
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Related Products
        |--------------------------------------------------------------------------
        |
        | একই category-এর অন্য published product দেখাবে।
        |
        */

        $relatedProducts = Product::query()
            ->with('category')
            ->withAvg(
                'approvedReviews as average_rating',
                'rating'
            )
            ->withCount(
                'approvedReviews as review_count'
            )
            ->where('status', 'published')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->latest()
            ->take(4)
            ->get();

        $averageRating = round(
            (float) ($product->average_rating ?? 0),
            1
        );

        $reviewCount = (int) (
            $product->review_count ?? 0
        );

        return view('products.show', compact(
            'product',
            'relatedProducts',
            'averageRating',
            'reviewCount'
        ));
    }
}

