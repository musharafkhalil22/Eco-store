<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Order Details</title>
</head>
<body style="
margin: 0;
padding: 0;
background-image: url('{{ public_path('logopicture.jpg') }}');
background-size: cover;
background-repeat: no-repeat;
background-position: center center;
background-attachment: fixed;
filter: brightness(90%);
">
    <h1>Order details</h1>

    <p>Customer Id: <strong>{{ $order->user_id }}</strong></p>
    <p>Customer Name: <strong>{{ $order->name }}</strong></p>
    <p>Customer Email: <strong>{{ $order->email }}</strong></p>
    <p>Customer Phone: <strong>{{ $order->phone }}</strong></p>
    <p>Customer Address: <strong>{{ $order->address }}</strong></p>

    <p>Product Id: <strong>{{ $order->product_id }}</strong></p>
    <p>Product Name: <strong>{{ $order->product_title }}</strong></p>
    <p>Product Price: <strong>Rs{{ $order->price }}</strong></p>
    <p>Product Quantity: <strong>{{ $order->quantity }}</strong></p>
    <p>Product Status: <strong>{{ $order->payment_status }}</strong></p>

    <img height="100" width="150" src="{{ public_path('product/' . $order->image) }}"
         alt="Product Image" class="img-fluid">
</body>
</html>
