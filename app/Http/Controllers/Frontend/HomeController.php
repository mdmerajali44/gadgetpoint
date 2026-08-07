<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('status', true)
            ->whereNull('parent_id')
            ->withCount([
                'publishedProducts as published_products_count',
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(12)
            ->get();

        $featuredProducts = Product::query()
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
                    ->orWhere('published_at', '<=', now());
            })
            ->where('is_featured', true)
            ->latest()
            ->take(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Featured product না থাকলে latest published product দেখাবে
        |--------------------------------------------------------------------------
        */

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::query()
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
                        ->orWhere('published_at', '<=', now());
                })
                ->latest()
                ->take(10)
                ->get();
        }

        $sliderProducts = $featuredProducts
            ->take(3)
            ->values();

        return view('frontend.home', compact(
            'categories',
            'featuredProducts',
            'sliderProducts'
        ));
    }
}