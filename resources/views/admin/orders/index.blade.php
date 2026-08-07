@extends('admin.layouts.app')

@section('title', 'Order Management')

@section('content')

<div class="admin-orders-page">

    <div class="admin-page-heading">

        <div>
            <span class="admin-page-subtitle">
                Order Management
            </span>

            <h1>Orders</h1>

            <p>
                View and manage customer orders.
            </p>
        </div>

    </div>

    {{-- Success Message --}}
    @if(session('success'))

        <div class="admin-order-alert success">

            <i class="fa-solid fa-circle-check"></i>

            <span>
                {{ session('success') }}
            </span>

        </div>

    @endif

    {{-- Order Table --}}
    <div class="admin-order-card">

        <div class="admin-order-card-header">

            <div>
                <h2>All Orders</h2>

                <p>
                    {{ $orders->total() }}
                    {{ Str::plural('order', $orders->total()) }}
                    found
                </p>
            </div>

        </div>

        @if($orders->count() > 0)

            <div class="admin-order-table-wrapper">

                <table class="admin-order-table">

                    <thead>

                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Order Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($orders as $order)

                            <tr>

                                {{-- Order Number --}}
                                <td>

                                    <a
                                        href="{{ route(
                                            'admin.orders.show',
                                            $order->id
                                        ) }}"
                                        class="admin-order-number"
                                    >
                                        {{ $order->order_number }}
                                    </a>

                                </td>

                                {{-- Customer --}}
                                <td>

                                    <div class="admin-order-customer">

                                        <div class="admin-order-avatar">
                                            {{ Str::upper(
                                                Str::substr(
                                                    $order->customer_name,
                                                    0,
                                                    1
                                                )
                                            ) }}
                                        </div>

                                        <div>
                                            <strong>
                                                {{ $order->customer_name }}
                                            </strong>

                                            @if($order->email)
                                                <small>
                                                    {{ $order->email }}
                                                </small>
                                            @endif
                                        </div>

                                    </div>

                                </td>

                                {{-- Phone --}}
                                <td>
                                    {{ $order->phone }}
                                </td>

                                {{-- Total --}}
                                <td>

                                    <strong class="admin-order-total">
                                        ৳{{ number_format(
                                            $order->total_amount,
                                            2
                                        ) }}
                                    </strong>

                                </td>

                                {{-- Payment --}}
                                <td>

                                    <div class="admin-payment-info">

                                        <span class="payment-method">
                                            {{ $order->payment_method === 'cod'
                                                ? 'COD'
                                                : strtoupper(
                                                    $order->payment_method
                                                ) }}
                                        </span>

                                        <span
                                            class="admin-status-badge
                                                payment-{{ $order->payment_status }}"
                                        >
                                            {{ ucfirst(
                                                $order->payment_status
                                            ) }}
                                        </span>

                                    </div>

                                </td>

                                {{-- Order Status --}}
                                <td>

                                    <span
                                        class="admin-status-badge
                                            order-{{ $order->order_status }}"
                                    >
                                        {{ ucfirst(
                                            $order->order_status
                                        ) }}
                                    </span>

                                </td>

                                {{-- Date --}}
                                <td>

                                    <div class="admin-order-date">

                                        <strong>
                                            {{ $order->created_at
                                                ->format('d M Y') }}
                                        </strong>

                                        <small>
                                            {{ $order->created_at
                                                ->format('h:i A') }}
                                        </small>

                                    </div>

                                </td>

                                {{-- Action --}}
                                <td>

                                    <a
                                        href="{{ route(
                                            'admin.orders.show',
                                            $order->id
                                        ) }}"
                                        class="admin-order-view-btn"
                                        title="View Order"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                        View
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($orders->hasPages())

                <div class="admin-order-pagination">
                    {{ $orders->links() }}
                </div>

            @endif

        @else

            <div class="admin-order-empty">

                <div class="admin-order-empty-icon">
                    <i class="fa-solid fa-box-open"></i>
                </div>

                <h3>No Orders Found</h3>

                <p>
                    Customer orders will appear here.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection