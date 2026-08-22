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
        $rules = [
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
        ];

        if (! auth()->check()) {
            $rules['customer_name'] = [
                'required',
                'string',
                'max:100',
            ];

            $rules['customer_email'] = [
                'required',
                'email',
                'max:150',
            ];
        }

        $validated = $request->validate($rules);

        $customerName = auth()->check()
            ? auth()->user()->name
            : $validated['customer_name'];

        $customerEmail = auth()->check()
            ? auth()->user()->email
            : $validated['customer_email'];

        $reviewExists = Review::query()
            ->where('product_id', $product->id)
            ->where(
                'customer_email',
                $customerEmail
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

            'customer_name' => $customerName,

            'customer_email' => $customerEmail,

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
