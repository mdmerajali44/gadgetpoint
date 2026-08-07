<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(
        Request $request,
        Product $product
    ): RedirectResponse {
        $validated = $request->validate([
            'customer_name' => [
                'required',
                'string',
                'max:100',
            ],

            'customer_email' => [
                'required',
                'email',
                'max:150',
            ],

            'rating' => [
                'required',
                'integer',
                'between:1,5',
            ],

            'comment' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        $reviewExists = Review::query()
            ->where('product_id', $product->id)
            ->where(
                'customer_email',
                $validated['customer_email']
            )
            ->exists();

        if ($reviewExists) {
            return back()
                ->withInput()
                ->with(
                    'review_error',
                    'You have already reviewed this product.'
                );
        }

        Review::create([
            'product_id' => $product->id,

            'user_id' => auth()->id(),

            'customer_name' =>
                $validated['customer_name'],

            'customer_email' =>
                $validated['customer_email'],

            'rating' => $validated['rating'],

            'comment' => $validated['comment'],

            'is_approved' => false,
        ]);

        return back()->with(
            'review_success',
            'Your review has been submitted and is waiting for approval.'
        );
    }
}