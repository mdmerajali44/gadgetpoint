<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;


class CheckoutController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Checkout Page
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('products.index')
                ->with('cart_error', 'Your cart is empty.');
        }

        $cartTotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('checkout.index', compact(
            'cart',
            'cartTotal'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Buy Now
    |--------------------------------------------------------------------------
    */

    public function buyNow(Request $request, Product $product)
    {
        if ($product->status !== 'published') {
            return back()->with(
                'cart_error',
                'This product is not available.'
            );
        }

        if ($product->stock_quantity <= 0) {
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

        $price = $product->sale_price
            ?: $product->regular_price;

        $cart = [
            $product->id => [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'image' => $product->image,
                'price' => (float) $price,
                'quantity' => $quantity,
                'stock_quantity' => $product->stock_quantity,
            ],
        ];

        session()->put('cart', $cart);

        return redirect()->route('checkout.index');
    }


public function store(Request $request)
{
    $validated = $request->validate([
        'customer_name' => [
            'required',
            'string',
            'max:100',
        ],
        'phone' => [
            'required',
            'string',
            'max:20',
        ],
        'email' => [
            'nullable',
            'email',
            'max:150',
        ],
        'district' => [
            'required',
            'string',
            'max:100',
        ],
        'address' => [
            'required',
            'string',
            'max:500',
        ],
        'note' => [
            'nullable',
            'string',
            'max:1000',
        ],
        'payment_method' => [
            'required',
            'in:cod',
        ],
    ]);

    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()
            ->route('products.index')
            ->with(
                'cart_error',
                'Your cart is empty.'
            );
    }

    try {

        $order = DB::transaction(function () use (
            $validated,
            $cart
        ) {

            $subtotal = 0;

            /*
            |--------------------------------------------------------------------------
            | প্রথমে stock check
            |--------------------------------------------------------------------------
            */

            $products = [];

            foreach ($cart as $item) {

                $product = Product::query()
                    ->lockForUpdate()
                    ->findOrFail($item['product_id']);

                if (
                    $product->status !== 'published' ||
                    $product->stock_quantity < $item['quantity']
                ) {
                    throw new \Exception(
                        $product->name .
                        ' does not have enough stock.'
                    );
                }

                $price = $product->sale_price
                    ?: $product->regular_price;

                $itemSubtotal =
                    (float) $price *
                    (int) $item['quantity'];

                $subtotal += $itemSubtotal;

                $products[] = [
                    'product' => $product,
                    'price' => (float) $price,
                    'quantity' => (int) $item['quantity'],
                    'subtotal' => $itemSubtotal,
                ];
            }

            $deliveryCharge = 0;

            $totalAmount =
                $subtotal + $deliveryCharge;

            /*
            |--------------------------------------------------------------------------
            | Order Create
            |--------------------------------------------------------------------------
            */

            $order = Order::create([
                'order_number' =>
                    'ORD-' .
                    now()->format('Ymd') .
                    '-' .
                    strtoupper(
                        Str::random(6)
                    ),

                'customer_name' =>
                    $validated['customer_name'],

                'phone' =>
                    $validated['phone'],

                'email' =>
                    $validated['email'] ?? null,

                'district' =>
                    $validated['district'],

                'address' =>
                    $validated['address'],

                'note' =>
                    $validated['note'] ?? null,

                'payment_method' =>
                    $validated['payment_method'],

                'payment_status' =>
                    'unpaid',

                'order_status' =>
                    'pending',

                'subtotal' =>
                    $subtotal,

                'delivery_charge' =>
                    $deliveryCharge,

                'total_amount' =>
                    $totalAmount,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Order Items + Stock Reduce
            |--------------------------------------------------------------------------
            */

            foreach ($products as $data) {

                $product = $data['product'];

                OrderItem::create([
                    'order_id' =>
                        $order->id,

                    'product_id' =>
                        $product->id,

                    'product_name' =>
                        $product->name,

                    'product_sku' =>
                        $product->sku,

                    'price' =>
                        $data['price'],

                    'quantity' =>
                        $data['quantity'],

                    'subtotal' =>
                        $data['subtotal'],
                ]);

                $product->decrement(
                    'stock_quantity',
                    $data['quantity']
                );
            }

            return $order;
        });

    } catch (\Throwable $e) {

        return back()
            ->withInput()
            ->with(
                'cart_error',
                $e->getMessage()
            );
    }

    session()->forget('cart');

    return redirect()
        ->route(
            'checkout.success',
            $order->order_number
        );
}


public function success(string $orderNumber)
    {
        $order = Order::query()
            ->with('items')
            ->where(
                'order_number',
                $orderNumber
            )
            ->firstOrFail();

        return view(
            'checkout.success',
            compact('order')
        );
    }

public function downloadPdf(string $orderNumber)
    {
        $order = Order::query()
            ->with('items')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        // DomPDF defaults to base_path('public'), but this cPanel deployment
        // serves files from the sibling public_html directory.
        config([
            'dompdf.public_path' => public_path(),
        ]);

        $pdf = Pdf::loadView(
            'checkout.invoice',
            compact('order')
        );

        return $pdf->download(
            $order->order_number . '.pdf'
        );
    }





}