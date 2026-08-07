<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Order List
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $orders = Order::query()
            ->latest()
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | Order Details
    |--------------------------------------------------------------------------
    */

    public function show(Order $order)
    {
        $order->load('items');

        return view('admin.orders.show', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Order Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => [
                'required',
                'in:pending,processing,shipped,delivered,cancelled',
            ],

            'payment_status' => [
                'required',
                'in:unpaid,paid,failed,refunded',
            ],
        ]);

        $order->update([
            'order_status' => $validated['order_status'],
            'payment_status' => $validated['payment_status'],
        ]);

        return back()->with(
            'success',
            'Order status updated successfully.'
        );
    }
}