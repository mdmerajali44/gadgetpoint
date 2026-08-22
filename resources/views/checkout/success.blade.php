@extends('layouts.app')

@section('title', 'Order Successful - GadgetPoint')

@section('content')

<div class="order-success-page">

    <div class="order-success-card">

        <div class="order-success-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <h1>Order Placed Successfully!</h1>

        <p class="order-success-message">
            Thank you for your order. We have received your order successfully.
        </p>

        <div class="order-number-box">
            <span>Order Number</span>

            <strong>
                {{ $order->order_number }}
            </strong>
        </div>

        <div class="order-success-info">

            <div class="order-success-info-row">
                <span>Customer Name</span>
                <strong>{{ $order->customer_name }}</strong>
            </div>

            <div class="order-success-info-row">
                <span>Phone</span>
                <strong>{{ $order->phone }}</strong>
            </div>

            @if($order->email)
                <div class="order-success-info-row">
                    <span>Email</span>
                    <strong>{{ $order->email }}</strong>
                </div>
            @endif

            <div class="order-success-info-row">
                <span>District</span>
                <strong>{{ $order->district }}</strong>
            </div>

            <div class="order-success-info-row">
                <span>Payment Method</span>

                <strong>
                    @if($order->payment_method === 'cod')
                        Cash on Delivery
                    @else
                        {{ strtoupper($order->payment_method) }}
                    @endif
                </strong>
            </div>

            <div class="order-success-info-row">
                <span>Payment Status</span>

                <strong class="status-unpaid">
                    {{ ucfirst($order->payment_status) }}
                </strong>
            </div>

            <div class="order-success-info-row">
                <span>Order Status</span>

                <strong class="status-pending">
                    {{ ucfirst($order->order_status) }}
                </strong>
            </div>

        </div>

        <div class="order-success-products">

            <h2>Order Items</h2>

            @foreach($order->items as $item)

                <div class="order-success-product">

                    <div class="order-success-product-info">

                        <h3>
                            {{ $item->product_name }}
                        </h3>

                        <p>
                            ৳{{ number_format($item->price, 2) }}
                            ×
                            {{ $item->quantity }}
                        </p>

                    </div>

                    <strong>
                        ৳{{ number_format($item->subtotal, 2) }}
                    </strong>

                </div>

            @endforeach

        </div>

        <div class="order-success-total">

            <div>
                <span>Subtotal</span>

                <strong>
                    ৳{{ number_format($order->subtotal, 2) }}
                </strong>
            </div>

            <div>
                <span>Delivery Charge</span>

                <strong>
                    ৳{{ number_format($order->delivery_charge, 2) }}
                </strong>
            </div>

            <div class="order-success-grand-total">

                <span>Total Amount</span>

                <strong>
                    ৳{{ number_format($order->total_amount, 2) }}
                </strong>

            </div>

        </div>

        <div class="order-success-actions">

            <a
                href="{{ route('home') }}"
                class="success-home-btn"
            >
                <i class="fa-solid fa-house"></i>
                Back to Home
            </a>

            <a
                href="{{ route(
                    'checkout.pdf',
                    $order->order_number
                ) }}"
                class="success-pdf-btn"
            >
                <i class="fa-solid fa-file-pdf"></i>
                Download PDF
            </a>

            <a
                href="{{ route('products.index') }}"
                class="success-shop-btn"
            >
                <i class="fa-solid fa-bag-shopping"></i>
                Continue Shopping
            </a>

        </div>

    </div>

</div>

@endsection
