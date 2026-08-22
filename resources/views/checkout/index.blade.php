@extends('layouts.app')

@section('title', 'Checkout - GadgetPoint')

@section('content')

<div class="checkout-page-container">

    <div class="checkout-page-header">
        <div>
            <span>Complete Your Order</span>
            <h1>Checkout</h1>
        </div>

        <a
            href="{{ route('cart.index') }}"
            class="checkout-back-cart"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Back to Cart
        </a>
    </div>

    @if(session('cart_error'))
        <div class="checkout-alert checkout-alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('cart_error') }}
        </div>
    @endif

    <div class="checkout-layout">

        {{-- Customer Information --}}
        <section class="checkout-form-card">

            <div class="checkout-section-title">
                <div class="checkout-section-icon">
                    <i class="fa-regular fa-user"></i>
                </div>

                <div>
                    <h2>Customer Information</h2>
                    <p>
                        Enter your delivery information below.
                    </p>
                </div>
            </div>

            <form
                action="#"
                method="POST"
                id="checkoutForm"
            >
                @csrf

                <div class="checkout-form-row">

                    <div class="checkout-form-group">
                        <label for="customer_name">
                            Full Name
                            <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="customer_name"
                            name="customer_name"
                            value="{{ old('customer_name') }}"
                            placeholder="Enter your full name"
                            required
                        >
                    </div>

                    <div class="checkout-form-group">
                        <label for="phone">
                            Phone Number
                            <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="01XXXXXXXXX"
                            required
                        >
                    </div>

                </div>

                <div class="checkout-form-row">

                    <div class="checkout-form-group">
                        <label for="email">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                        >
                    </div>

                    <div class="checkout-form-group">
                        <label for="district">
                            District
                            <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="district"
                            name="district"
                            value="{{ old('district') }}"
                            placeholder="Enter district"
                            required
                        >
                    </div>

                </div>

                <div class="checkout-form-group">

                    <label for="address">
                        Delivery Address
                        <span>*</span>
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        rows="4"
                        placeholder="House, road, area, thana..."
                        required
                    >{{ old('address') }}</textarea>

                </div>

                <div class="checkout-form-group">

                    <label for="note">
                        Order Note
                    </label>

                    <textarea
                        id="note"
                        name="note"
                        rows="3"
                        placeholder="Any special instruction..."
                    >{{ old('note') }}</textarea>

                </div>

                {{-- Payment --}}
                <div class="checkout-payment-section">

                    <div class="checkout-section-title">

                        <div class="checkout-section-icon">
                            <i class="fa-regular fa-credit-card"></i>
                        </div>

                        <div>
                            <h2>Payment Method</h2>
                            <p>
                                Select your preferred payment method.
                            </p>
                        </div>

                    </div>

                    <label class="payment-option">

                        <input
                            type="radio"
                            name="payment_method"
                            value="cod"
                            checked
                        >

                        <span class="payment-option-icon">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </span>

                        <span class="payment-option-content">
                            <strong>Cash on Delivery</strong>

                            <small>
                                Pay when you receive your order.
                            </small>
                        </span>

                    </label>

                </div>

                <button
                    type="submit"
                    class="place-order-btn"
                >
                    <i class="fa-solid fa-bag-shopping"></i>
                    Place Order
                </button>

            </form>

        </section>

        {{-- Order Summary --}}
        <aside class="checkout-summary-card">

            <h2>Order Summary</h2>

            <div class="checkout-products">

                @foreach($cart as $item)

                    @php
                        $itemSubtotal =
                            $item['price'] * $item['quantity'];
                    @endphp

                    <div class="checkout-product-item">

                        <div class="checkout-product-image">

                            @if(
                                !empty($item['image']) &&
                                file_exists(public_path($item['image']))
                            )
                                <img
                                    src="{{ asset($item['image']) }}"
                                    alt="{{ $item['name'] }}"
                                >
                            @else
                                <div class="checkout-image-placeholder">
                                    <i class="fa-regular fa-image"></i>
                                </div>
                            @endif

                            <span class="checkout-product-quantity">
                                {{ $item['quantity'] }}
                            </span>

                        </div>

                        <div class="checkout-product-info">

                            <h3>
                                {{ $item['name'] }}
                            </h3>

                            <p>
                                ৳{{ number_format(
                                    $item['price'],
                                    2
                                ) }}
                                ×
                                {{ $item['quantity'] }}
                            </p>

                        </div>

                        <strong class="checkout-product-subtotal">
                            ৳{{ number_format(
                                $itemSubtotal,
                                2
                            ) }}
                        </strong>

                    </div>

                @endforeach

            </div>

            <div class="checkout-summary-divider"></div>

            <div class="checkout-summary-row">
                <span>Subtotal</span>

                <strong>
                    ৳{{ number_format(
                        $cartTotal,
                        2
                    ) }}
                </strong>
            </div>

            <div class="checkout-summary-row">
                <span>Delivery Charge</span>
                <span>৳0.00</span>
            </div>

            <div class="checkout-summary-divider"></div>

            <div class="checkout-summary-total">

                <span>Total</span>

                <strong>
                    ৳{{ number_format(
                        $cartTotal,
                        2
                    ) }}
                </strong>

            </div>

            <div class="checkout-security-note">
                <i class="fa-solid fa-shield-halved"></i>

                <span>
                    Your order information is protected.
                </span>
            </div>

        </aside>

    </div>

</div>

@endsection
