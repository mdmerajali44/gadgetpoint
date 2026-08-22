@extends('layouts.app')

@section('title', 'Shopping Cart - GadgetPoint')

@section('content')

<div class="cart-page-container">

    <div class="cart-page-header">
        <div>
            <span>Your Shopping Cart</span>
            <h1>Cart</h1>
        </div>

        <a href="{{ route('products.index') }}" class="continue-shopping-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Continue Shopping
        </a>
    </div>

    @if(session('cart_success'))
        <div class="cart-alert cart-alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('cart_success') }}
        </div>
    @endif

    @if(session('cart_error'))
        <div class="cart-alert cart-alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('cart_error') }}
        </div>
    @endif

    @if(count($cart) > 0)

        @php
            $cartTotal = 0;
        @endphp

        <div class="cart-layout">

            <div class="cart-items">

                @foreach($cart as $item)

                    @php
                        $subtotal =
                            $item['price'] *
                            $item['quantity'];

                        $cartTotal += $subtotal;
                    @endphp

                    <div class="cart-item">

                        <div class="cart-item-image">

                            @if(
                                !empty($item['image']) &&
                                file_exists(public_path($item['image']))
                            )
                                <img
                                    src="{{ asset($item['image']) }}"
                                    alt="{{ $item['name'] }}"
                                >
                            @else
                                <div class="cart-image-placeholder">
                                    <i class="fa-regular fa-image"></i>
                                </div>
                            @endif

                        </div>

                        <div class="cart-item-info">

                            <h3>
                                <a
                                    href="{{ route(
                                        'products.show',
                                        $item['slug']
                                    ) }}"
                                >
                                    {{ $item['name'] }}
                                </a>
                            </h3>

                            <p class="cart-item-price">
                                ৳{{ number_format(
                                    $item['price'],
                                    2
                                ) }}
                            </p>

                        </div>

                        <div class="cart-item-quantity">

                            <form
                                action="{{ route(
                                    'cart.update',
                                    $item['product_id']
                                ) }}"
                                method="POST"
                                class="cart-quantity-form"
                            >
                                @csrf
                                @method('PATCH')

                                <label>Quantity</label>

                                <div class="quantity-box">

                                    <button
                                        type="button"
                                        class="quantity-minus"
                                    >
                                        <i class="fa-solid fa-minus"></i>
                                    </button>

                                    <input
                                        type="number"
                                        name="quantity"
                                        value="{{ $item['quantity'] }}"
                                        min="1"
                                        max="{{ $item['stock_quantity'] }}"
                                        readonly
                                    >

                                    <button
                                        type="button"
                                        class="quantity-plus"
                                    >
                                        <i class="fa-solid fa-plus"></i>
                                    </button>

                                </div>

                            </form>

                        </div>

                        <div class="cart-item-subtotal">

                            <span>Subtotal</span>

                            <strong>
                                ৳{{ number_format(
                                    $subtotal,
                                    2
                                ) }}
                            </strong>

                        </div>

                        <div class="cart-item-remove">

                            <form
                                action="{{ route(
                                    'cart.remove',
                                    $item['product_id']
                                ) }}"
                                method="POST"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="cart-remove-btn"
                                    title="Remove Product"
                                >
                                    <i class="fa-solid fa-trash"></i>
                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

            <aside class="cart-summary">

                <h2>Order Summary</h2>

                <div class="cart-summary-row">
                    <span>Subtotal</span>

                    <strong>
                        ৳{{ number_format(
                            $cartTotal,
                            2
                        ) }}
                    </strong>
                </div>

                <div class="cart-summary-row">
                    <span>Delivery</span>
                    <span>Calculated at checkout</span>
                </div>

                <div class="cart-summary-total">
                    <span>Total</span>

                    <strong>
                        ৳{{ number_format(
                            $cartTotal,
                            2
                        ) }}
                    </strong>
                </div>

                <a
                    href="{{ route('checkout.index') }}"
                    class="cart-checkout-btn"
                >
                    Proceed to Checkout
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <form
                    action="{{ route('cart.clear') }}"
                    method="POST"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="cart-clear-btn"
                    >
                        <i class="fa-solid fa-trash-can"></i>
                        Clear Cart
                    </button>

                </form>

            </aside>

        </div>

    @else

        <div class="empty-cart">

            <div class="empty-cart-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>

            <h2>Your cart is empty</h2>

            <p>
                You haven't added any products to your cart yet.
            </p>

            <a
                href="{{ route('products.index') }}"
                class="empty-cart-shop-btn"
            >
                Start Shopping
            </a>

        </div>

    @endif

</div>

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.cart-quantity-form').forEach(function (form) {

        const input = form.querySelector('input[name="quantity"]');
        const minus = form.querySelector('.quantity-minus');
        const plus = form.querySelector('.quantity-plus');

        function submitQuantity() {
            form.submit();
        }

        minus.addEventListener('click', function () {

            let value = parseInt(input.value) || 1;

            if (value > 1) {
                input.value = value - 1;
                submitQuantity();
            }

        });

        plus.addEventListener('click', function () {

            let value = parseInt(input.value) || 1;
            const max = parseInt(input.max) || 999;

            if (value < max) {
                input.value = value + 1;
                submitQuantity();
            }

        });

    });

});
</script>
@endpush