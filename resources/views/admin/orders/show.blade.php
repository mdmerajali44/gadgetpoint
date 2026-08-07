@extends('admin.layouts.app')

@section('title', 'Order Details')

@section('content')

<div class="admin-order-details-page">

    <div class="admin-page-heading">

        <div>
            <span class="admin-page-subtitle">
                Order Details
            </span>

            <h1>{{ $order->order_number }}</h1>

            <p>
                Placed on
                {{ $order->created_at->format('d M Y, h:i A') }}
            </p>
        </div>

        <a
            href="{{ route('admin.orders.index') }}"
            class="admin-back-btn"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Back to Orders
        </a>

    </div>

    @if(session('success'))
        <div class="admin-order-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-order-details-grid">

        {{-- Left Side --}}
        <div class="admin-order-details-left">

            {{-- Customer Info --}}
            <section class="admin-order-details-card">

                <h2>Customer Information</h2>

                <div class="admin-order-info-grid">

                    <div>
                        <span>Name</span>
                        <strong>{{ $order->customer_name }}</strong>
                    </div>

                    <div>
                        <span>Phone</span>
                        <strong>{{ $order->phone }}</strong>
                    </div>

                    <div>
                        <span>Email</span>
                        <strong>
                            {{ $order->email ?: 'Not provided' }}
                        </strong>
                    </div>

                    <div>
                        <span>District</span>
                        <strong>{{ $order->district }}</strong>
                    </div>

                </div>

                <div class="admin-order-address">
                    <span>Delivery Address</span>
                    <p>{{ $order->address }}</p>
                </div>

                @if($order->note)
                    <div class="admin-order-address">
                        <span>Order Note</span>
                        <p>{{ $order->note }}</p>
                    </div>
                @endif

            </section>

            {{-- Order Items --}}
            <section class="admin-order-details-card">

                <h2>Order Items</h2>

                <div class="admin-order-items-table-wrapper">

                    <table class="admin-order-items-table">

                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($order->items as $item)

                                <tr>

                                    <td>
                                        <div class="admin-order-product">

                                            <div>
                                                <strong>
                                                    {{ $item->product_name }}
                                                </strong>

                                                @if($item->product_sku)
                                                    <small>
                                                        SKU:
                                                        {{ $item->product_sku }}
                                                    </small>
                                                @endif
                                            </div>

                                        </div>
                                    </td>

                                    <td>
                                        ৳{{ number_format($item->price, 2) }}
                                    </td>

                                    <td>
                                        {{ $item->quantity }}
                                    </td>

                                    <td>
                                        <strong>
                                            ৳{{ number_format(
                                                $item->subtotal,
                                                2
                                            ) }}
                                        </strong>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </section>

        </div>

        {{-- Right Side --}}
        <aside class="admin-order-details-right">

            {{-- Status Update --}}
            <section class="admin-order-details-card">

                <h2>Update Status</h2>

                <form
                    action="{{ route(
                        'admin.orders.status',
                        $order->id
                    ) }}"
                    method="POST"
                    class="admin-order-status-form"
                >
                    @csrf
                    @method('PATCH')

                    <div class="admin-order-form-group">

                        <label for="order_status">
                            Order Status
                        </label>

                        <select
                            name="order_status"
                            id="order_status"
                            required
                        >
                            <option
                                value="pending"
                                {{ $order->order_status === 'pending'
                                    ? 'selected'
                                    : '' }}
                            >
                                Pending
                            </option>

                            <option
                                value="processing"
                                {{ $order->order_status === 'processing'
                                    ? 'selected'
                                    : '' }}
                            >
                                Processing
                            </option>

                            <option
                                value="shipped"
                                {{ $order->order_status === 'shipped'
                                    ? 'selected'
                                    : '' }}
                            >
                                Shipped
                            </option>

                            <option
                                value="delivered"
                                {{ $order->order_status === 'delivered'
                                    ? 'selected'
                                    : '' }}
                            >
                                Delivered
                            </option>

                            <option
                                value="cancelled"
                                {{ $order->order_status === 'cancelled'
                                    ? 'selected'
                                    : '' }}
                            >
                                Cancelled
                            </option>
                        </select>

                    </div>

                    <div class="admin-order-form-group">

                        <label for="payment_status">
                            Payment Status
                        </label>

                        <select
                            name="payment_status"
                            id="payment_status"
                            required
                        >
                            <option
                                value="unpaid"
                                {{ $order->payment_status === 'unpaid'
                                    ? 'selected'
                                    : '' }}
                            >
                                Unpaid
                            </option>

                            <option
                                value="paid"
                                {{ $order->payment_status === 'paid'
                                    ? 'selected'
                                    : '' }}
                            >
                                Paid
                            </option>

                            <option
                                value="failed"
                                {{ $order->payment_status === 'failed'
                                    ? 'selected'
                                    : '' }}
                            >
                                Failed
                            </option>

                            <option
                                value="refunded"
                                {{ $order->payment_status === 'refunded'
                                    ? 'selected'
                                    : '' }}
                            >
                                Refunded
                            </option>
                        </select>

                    </div>

                    <button
                        type="submit"
                        class="admin-order-update-btn"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        Update Status
                    </button>

                </form>

            </section>

            {{-- Summary --}}
            <section class="admin-order-details-card">

                <h2>Order Summary</h2>

                <div class="admin-order-summary-row">
                    <span>Subtotal</span>

                    <strong>
                        ৳{{ number_format($order->subtotal, 2) }}
                    </strong>
                </div>

                <div class="admin-order-summary-row">
                    <span>Delivery Charge</span>

                    <strong>
                        ৳{{ number_format(
                            $order->delivery_charge,
                            2
                        ) }}
                    </strong>
                </div>

                <div class="admin-order-summary-total">

                    <span>Total</span>

                    <strong>
                        ৳{{ number_format(
                            $order->total_amount,
                            2
                        ) }}
                    </strong>

                </div>

                <div class="admin-order-summary-row">
                    <span>Payment Method</span>

                    <strong>
                        {{ $order->payment_method === 'cod'
                            ? 'Cash on Delivery'
                            : strtoupper($order->payment_method) }}
                    </strong>
                </div>

            </section>

        </aside>

    </div>

</div>

@endsection