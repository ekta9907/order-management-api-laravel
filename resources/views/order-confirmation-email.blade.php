<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
</head>
<body>

    <h2>Thank you for your order!</h2>

    <p>Hello {{ $order->user->name }},</p>

    <p>Your order has been successfully placed.</p>

    <h3>Order Details</h3>

    <p>
        Order Number: {{ $order->order_number }}
    </p>

    <p>
        Order Status: {{ $order->status }}
    </p>

    <p>
        Total Amount: ₹{{ number_format((float) $order->total_amount, 2) }}
    </p>

    <h3>Products</h3>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₹{{ $item->unit_price }}</td>
                    <td>₹{{ $item->subtotal }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Thank you for shopping with us!</p>

</body>
</html>