<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.css')
    <style>
        .order-table img {
            max-width: 80px;
            height: auto;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .status-badge {
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .action-buttons .btn {
            min-width: 80px;
            margin: 2px;
        }

        @media (max-width: 768px) {
            .order-panel-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .search-bar input {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        @include('admin.sidebar')
        <div class="container-fluid page-body-wrapper">
            @include('admin.navebar')
            <div class="main-panel">
                <div class="content-wrapper p-4 bg-light">
                    <!-- Order Panel -->
                    <div class="card shadow-sm border-0">
                        <!-- Header -->
                        <div class="card-header bg-primary text-white py-3">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                                <h2 class="h4 mb-3 mb-md-0">Order Management</h2>
                                <form action="{{ url('search') }}" method="GET" class="w-100 w-md-auto">
                                    @csrf
                                    <div class="input-group">
                                        <input type="text" name="search" 
                                               class="form-control form-control-sm" 
                                               placeholder="Search by Order ID or Customer">
                                        <button class="btn btn-sm btn-light" type="submit">
                                            <i class="bi bi-search">Search</i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Order Table -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>Phone</th>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                        <th>Payment</th>
                                        <th>Delivery</th>
                                        <th>Image</th>
                                        <th>Delivered</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($order as $order)
                                        <tr>
                                            <td style="color: rgb(221, 211, 211)" class="align-middle">{{ $order->name }}</td>
                                            <td style="color: rgb(221, 211, 211)" class="align-middle">{{ $order->email }}</td>
                                            <td style="color: rgb(221, 211, 211)" class="align-middle">{{ $order->address }}</td>
                                            <td style="color: rgb(221, 211, 211)" class="align-middle">{{ $order->phone }}</td>
                                            <td style="color: rgb(221, 211, 211)" class="align-middle">{{ $order->product_title }}</td>
                                            <td style="color: rgb(221, 211, 211)" class="align-middle">{{ $order->quantity }}</td>
                                            <td style="color: rgb(221, 211, 211)" class="align-middle">{{ $order->price }}</td>
                                            <td class="align-middle">
                                                <span class="status-badge badge rounded-pill 
                                                    @if($order->payment_status == 'Paid') bg-success
                                                    @else bg-warning text-dark @endif">
                                                    {{ $order->payment_status }}
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="status-badge badge rounded-pill 
                                                    @if($order->delivery_status == 'Delivered') bg-success
                                                    @elseif($order->delivery_status == 'Processing') bg-primary
                                                    @else bg-danger @endif">
                                                    {{ $order->delivery_status }}
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                <img src="{{ asset('product/' . $order->image) }}" 
                                                     alt="Product Image" 
                                                     class="img-thumbnail">
                                            </td>
                                            <td class="align-middle">
                                                @if ($order->delivery_status == 'Processing')
                                                    <a href="{{ url('delivered', $order->id) }}" 
                                                       onclick="return confirm('Are You Sure This Product is Delivered')"
                                                       class="btn btn-sm btn-success d-inline-block">
                                                       Mark Delivered
                                                    </a>
                                                @else
                                                    <span class="text-success">
                                                        <i class="bi bi-check2-circle"></i> Delivered
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <div class="action-buttons d-flex flex-column gap-1">
                                                    <a href="{{ url('print_pdf', $order->id) }}" 
                                                       class="btn btn-sm btn-secondary">
                                                       <i class="bi bi-printer"></i> PDF
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center py-4 text-muted">
                                                <i class="bi bi-exclamation-circle fs-4"></i>
                                                <p class="mt-2">No orders found</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="card-footer bg-white">
                            <nav aria-label="Orders navigation">
                                <ul class="pagination justify-content-center mb-0">
                                    <!-- Add your pagination links here -->
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('admin.script')
    </div>
</body>
</html>