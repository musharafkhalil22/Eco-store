<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>My Orders</title>
    @include('home.css')
</head>

<body>
    <div class="hero_area">
        <!-- Header Section -->
        @include('home.header')

        <!-- Display Alert Messages -->
        <div class="container">
            @if (session()->has('message'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @elseif (session()->has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        <!-- Orders Section -->
        <div class="container mt-5">
            <h1 class="mb-4 text-center">My Orders</h1>

            <!-- Orders Table -->
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Image</th>
                            <th>Payment Status</th>
                            <th>Delivery Status</th>
                            <th>Cancel Order</th>
                            <th>Order Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order as $order)
                            <tr>
                                <td>{{ $order->product_title }}</td>
                                <td>{{ $order->quantity }}</td>
                                <td>Rs {{ number_format($order->price, 2) }}</td>
                                <td>
                                    <img style="height: 100px; widh: 100px;" src="{{ asset('product/' . $order->image) }}" alt="{{ $order->product_title }}">
                                </td>
                                <td>{{ $order->payment_status }}</td>
                                <td>
                                    @if ($order->delivery_status == 'Processing')
                                        <span class="badge bg-warning">{{ $order->delivery_status }}</span>
                                    @else
                                        <span class="badge bg-success">{{ $order->delivery_status }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($order->delivery_status == 'Processing')
                                        <a onclick="return confirm('Are You Sure to Cancel This Order?')"
                                           class="btn btn-sm btn-danger"
                                           href="{{ url('cancel_order', $order->id) }}">
                                            Cancel
                                        </a>
                                    @else
                                        <p class="text-muted">Not Allowed</p>
                                    @endif
                                </td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    @include('home.footer')
    <div class="cpy_">
        <p class="mx-auto">© 2024 All Rights Reserved By MK-Tech<br>
            
            Developed by <a href="https://www.linkedin.com/in/musharaf-khalil-03911433b/" target="_blank">Musharaf Khalil - MK Tech</a>
        </p>
    </div>

    <!-- Scripts -->
    @include('home.script')
</body>

</html>
