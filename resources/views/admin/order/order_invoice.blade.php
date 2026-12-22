
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Invoice</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header {
            margin-bottom: 20px;
        }

        .header h2 {
            color: green;
            text-align: center;
        }

        .info-table td {
            width: 50%;
            vertical-align: top;
            padding: 10px;
        }

        .font {
            font-size: 13px;
            line-height: 25px;
        }

        .invoice-title {
            color: green;
        }

        .product-table {
            margin-top: 20px;
        }

        .product-table th {
            background-color: #eeeeee;
            padding: 10px 5px;
            border: 1px solid #ddd;
        }

        .product-table td {
            padding: 8px 5px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .product-table img {
            width: 50px;
            height: 50px;
        }

        .total-table {
            margin-top: 20px;
        }

        .total-table td {
            padding: 8px;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            color: #777;
        }
    </style>
</head>

<body>

    <!-- Invoice Header -->
    <div class="header">
        <h2>ORDER INVOICE</h2>
    </div>

    <!-- Customer and Invoice Information -->
    <table class="info-table">
        <tr>
            <td>
                <h3 class="invoice-title">Customer Information</h3>

                <p class="font">
                    <strong>Name:</strong>
                    {{ $order->name }} <br>

                    <strong>Email:</strong>
                    {{ $order->email }} <br>

                    <strong>Phone:</strong>
                    {{ $order->phone }} <br>

                    @php
                        $div = optional($order->division)->division_name;
                        $dis = optional($order->district)->district_name;
                        $state = optional($order->state)->state_name;
                    @endphp

                    <strong>Address:</strong>
                    {{ $order->adress }}
                    / {{ $div }}
                    / {{ $dis }}
                    / {{ $state }}
                    <br>

                    <strong>Post Code:</strong>
                    {{ $order->post_code }}
                </p>
            </td>

            <td>
                <h3 class="invoice-title">Invoice Information</h3>

                <p class="font">
                    <strong>Invoice No:</strong>
                    #{{ $order->invoice_no }} <br>

                    <strong>Order Date:</strong>
                    {{ $order->order_date }} <br>

                    <strong>Delivery Date:</strong>
                    {{ $order->delivered_date }} <br>

                    <strong>Payment Type:</strong>
                    {{ $order->payment_method }}
                </p>
            </td>
        </tr>
    </table>

    <!-- Product Details -->
    <h3 class="invoice-title">Order Details</h3>

    <table class="product-table">

        <thead>
            <tr>
                <th>Image</th>
                <th>Product Name</th>
                <th>Color</th>
                <th>Size</th>
                <th>Code</th>
                <th>Quantity</th>
                <th>Vendor</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>

            @foreach($orderItem as $item)

                <tr>
                    <!-- Product Image -->
                    <td>
                        <img
                            src="{{ public_path($item->product->product_thambnail) }}"
                            alt="Product"
                        >
                    </td>

                    <!-- Product Name -->
                    <td>
                        {{ $item->product->product_name ?? 'N/A' }}
                    </td>

                    <!-- Color -->
                    <td>
                        {{ $item->color ?? 'N/A' }}
                    </td>

                    <!-- Size -->
                    <td>
                        {{ $item->size ?? 'N/A' }}
                    </td>

                    <!-- Product Code -->
                    <td>
                        {{ $item->product->product_code ?? 'N/A' }}
                    </td>

                    <!-- Quantity -->
                    <td>
                        {{ $item->qty }}
                    </td>

                    <!-- Vendor -->
                    <td>
                        @if($item->vendor_id == NULL)
                            Owner
                        @else
                            {{ optional($item->product->vendor)->name ?? 'N/A' }}
                        @endif
                    </td>

                    <!-- Unit Price -->
                    <td>
                        ${{ number_format($item->price, 2) }}
                    </td>

                    <!-- Total Price -->
                    <td>
                        ${{ number_format($item->price * $item->qty, 2) }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    <!-- Order Summary -->
    <table class="total-table">

        <tr>
            <td class="text-right">
                <h3>
                    <span class="invoice-title">Subtotal:</span>
                    ${{ number_format($order->amount, 2) }}
                </h3>

                <h2>
                    <span class="invoice-title">Total:</span>
                    ${{ number_format($order->amount, 2) }}
                </h2>
            </td>
        </tr>

    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Thank you for shopping with us!</p>
        <p>We appreciate your business.</p>
    </div>

</body>
</html>
