<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Cart Page
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $cart = session()->get('cart', []);

        return view('cart.index', compact('cart'));
    }

    /*
    |--------------------------------------------------------------------------
    | Add To Cart
    |--------------------------------------------------------------------------
    */

    public function add(Request $request, Product $product)
    {
        if ($product->status !== 'published') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'This product is not available.',
                ], 422);
            }

            return back()->with(
                'cart_error',
                'This product is not available.'
            );
        }

        if ($product->stock_quantity <= 0) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'This product is out of stock.',
                ], 422);
            }

            return back()->with(
                'cart_error',
                'This product is out of stock.'
            );
        }

        $quantity = (int) $request->input('quantity', 1);

        if ($quantity < 1) {
            $quantity = 1;
        }

        if ($quantity > $product->stock_quantity) {
            $quantity = $product->stock_quantity;
        }

        $cart = session()->get('cart', []);

        $productId = $product->id;

        $price = $product->sale_price
            ?: $product->regular_price;

        if (isset($cart[$productId])) {

            $newQuantity =
                $cart[$productId]['quantity'] + $quantity;

            $cart[$productId]['quantity'] = min(
                $newQuantity,
                $product->stock_quantity
            );

        } else {

            $cart[$productId] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'image' => $product->image,
                'price' => (float) $price,
                'quantity' => $quantity,
                'stock_quantity' => $product->stock_quantity,
            ];
        }

        session()->put('cart', $cart);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Product added to cart successfully.',
                'cart_count' => collect($cart)
                    ->filter(fn ($item) => is_array($item) && isset($item['product_id']))
                    ->count(),
            ]);
        }

        return back()->with(
            'cart_success',
            'Product added to cart successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Cart Quantity
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$product->id])) {
            return back()->with(
                'cart_error',
                'Product not found in cart.'
            );
        }

        $quantity = min(
            (int) $request->quantity,
            $product->stock_quantity
        );

        $cart[$product->id]['quantity'] = $quantity;
        $cart[$product->id]['stock_quantity'] =
            $product->stock_quantity;

        session()->put('cart', $cart);

        return back()->with(
            'cart_success',
            'Cart updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Remove Product From Cart
    |--------------------------------------------------------------------------
    */

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);

            session()->put('cart', $cart);
        }

        return back()->with(
            'cart_success',
            'Product removed from cart.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Clear Cart
    |--------------------------------------------------------------------------
    */

    public function clear()
    {
        session()->forget('cart');

        return back()->with(
            'cart_success',
            'Cart cleared successfully.'
        );
    }
}
