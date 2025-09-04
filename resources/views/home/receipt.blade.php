<!-- resources/views/order/receipt.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Order Receipt</title>
    <style>
        /* Add your styles here for the receipt */
        .receipt {
            font-family: Arial, sans-serif;
        }
        .receipt h1 {
            text-align: center;
            font-size: 24px;
        }
        .receipt p {
            font-size: 18px;
        }
        .receipt .details {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <h1>Order Receipt</h1>
        
        <p><strong>Customer Name:</strong> {{ $buy->name }}</p>
        <p><strong>Email:</strong> {{ $buy->email }}</p>
        <p><strong>Phone:</strong> {{ $buy->phone }}</p>
        <p><strong>Shipping Address:</strong> {{ $buy->adress }}</p>

        <div class="details">
            <p><strong>Product Name:</strong> {{ $buy->product_title }}</p>
            <p><strong>Product Price:</strong> Rs{{ $buy->price }}</p>
           
        </div>
    </div>
</body>
</html>
