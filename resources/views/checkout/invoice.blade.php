<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>{{ $order->order_number }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: DejaVu Sans, sans-serif;
            color: #1e293b;
            font-size: 12px;
        }

        .invoice {
            width: 100%;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 5px;
            color: #315efb;
            font-size: 24px;
        }

        .header p {
            margin: 0;
            color: #64748b;
        }

        .order-number {
            margin-bottom: 22px;
            padding: 12px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
        }

        .order-number strong {
            color: #315efb;
        }

        .info-table,
        .items-table,
        .total-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table {
            margin-bottom: 25px;
        }

        .info-table td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-table td:first-child {
            width: 35%;
            color: #64748b;
        }

        h2 {
            margin: 0 0 10px;
            font-size: 16px;
        }

        .items-table {
            margin-bottom: 20px;
        }

        .items-table th,
        .items-table td {
            padding: 9px;
            border: 1px solid #e2e8f0;
            text-align: left;
        }

        .items-table th {
            background: #f1f5f9;
        }

        .text-right {
            text-align: right !important;
        }

        .total-table {
            width: 45%;
            margin-left: auto;
        }

        .total-table td {
            padding: 7px;
        }

        .grand-total td {
            padding-top: 12px;
            border-top: 1px solid #cbd5e1;
            font-size: 15px;
            font-weight: bold;
        }

        .grand-total td:last-child {
            color: #315efb;
        }

        .footer {
            margin-top: 35px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>

<body>

<div class="invoice">

    <div class="header">
        <h1>GadgetPoint</h1>
        <p>Order Invoice</p>
    </div>

    <div class="order-number">
        Order Number:
        <strong>{{ $order->order_number }}</strong>
    </div>

    <table class="info-table">
        <tr>
            <td>Customer Name</td>
            <td>{{ $order->customer_name }}</td>
        </tr>

        <tr>
            <td>Phone</td>
            <td>{{ $order->phone }}</td>
        </tr>

        @if($order->email)
            <tr>
                <td>Email</td>
                <td>{{ $order->email }}</td>
            </tr>
        @endif

        <tr>
            <td>District</td>
            <td>{{ $order->district }}</td>
        </tr>

        <tr>
            <td>Delivery Address</td>
            <td>{{ $order->address }}</td>
        </tr>

        <tr>
            <td>Payment Method</td>
            <td>
                {{ $order->payment_method === 'cod'
                    ? 'Cash on Delivery'
                    : strtoupper($order->payment_method) }}
            </td>
        </tr>

        <tr>
            <td>Payment Status</td>
            <td>{{ ucfirst($order->payment_status) }}</td>
        </tr>

        <tr>
            <td>Order Status</td>
            <td>{{ ucfirst($order->order_status) }}</td>
        </tr>
    </table>

    <h2>Order Items</h2>

    <table class="items-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>

        <tbody>

            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>

                    <td>
                        BDT {{ number_format($item->price, 2) }}
                    </td>

                    <td>
                        {{ $item->quantity }}
                    </td>

                    <td class="text-right">
                        BDT {{ number_format($item->subtotal, 2) }}
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>

    <table class="total-table">

        <tr>
            <td>Subtotal</td>
            <td class="text-right">
                BDT {{ number_format($order->subtotal, 2) }}
            </td>
        </tr>

        <tr>
            <td>Delivery Charge</td>
            <td class="text-right">
                BDT {{ number_format($order->delivery_charge, 2) }}
            </td>
        </tr>

        <tr class="grand-total">
            <td>Total</td>

            <td class="text-right">
                BDT {{ number_format($order->total_amount, 2) }}
            </td>
        </tr>

    </table>

    <div class="footer">
        Thank you for shopping with gadged-point.
    </div>

</div>

</body>
</html>
