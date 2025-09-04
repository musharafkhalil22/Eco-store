<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <style>
        .table td.text-wrap {
            word-wrap: break-word;
            /* Forces the text to wrap inside the cell */
            white-space: normal;
            /* Ensures the text behaves normally and doesn't overflow */
            width: 300px;
            "

        }
    </style>

    @include('admin.css')
</head>

<body>
    <div class="container-scroller">
        <div class="row p-0 m-0 proBanner" id="proBanner">
            <div class="col-md-12 p-0 m-0">
                <div class="card-body card-body-padding d-flex align-items-center justify-content-between">
                    <div class="ps-lg-1">
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="mb-0 font-weight-medium me-3 buy-now-text">Free 24/7 customer support, updates, and
                                more with this template!</p>
                            <a href="https://www.bootstrapdash.com/product/corona-free/?utm_source=organic&utm_medium=banner&utm_campaign=buynow_demo"
                                target="_blank" class="btn me-2 buy-now-btn border-0">Get Pro</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="https://www.bootstrapdash.com/product/corona-free/"><i
                                class="mdi mdi-home me-3 text-white"></i></a>
                        <button id="bannerClose" class="btn border-0 p-0">
                            <i class="mdi mdi-close text-white me-0"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- partial:partials/_sidebar.html -->
        @include('admin.sidebar')
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_navbar.html -->
            @include('admin.navebar')
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">

                    @if (session()->has('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session()->get('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="container mt-5">
                        <h2 class="text-center mb-4 text-primary">Product List</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover shadow-sm">
                                <thead class="table-primary">
                                    <tr class="text-center">
                                        <th scope="col">#</th>
                                        <th scope="col">Product Title</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Discounted Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($product as $product)
                                        <tr class="text-center align-middle">
                                            <th scope="row">{{ $product->id }}</th>
                                            <td>{{ $product->title }}</td>
                                            <td class="text-wrap">{{ $product->description }}</td>
                                            <td>{{ $product->Price }}</td>
                                            <td>{{ $product->discount_price }}</td>
                                            <td>{{ $product->quantity }}</td>
                                            <td>{{ $product->catagory }}</td>
                                            <td>
                                                <!-- Thumbnail with clickable modal -->
                                                @if ($product->image)
                                                    <a href="#" data-bs-toggle="modal"
                                                        data-bs-target="#imageModal{{ $product->id }}">
                                                        <img src="{{ asset('/product/' . $product->image) }}"
                                                            alt="Product Image" class="img-thumbnail"
                                                            style="width: 80px; height: 80px; object-fit: cover;">
                                                    </a>
                                                    <!-- Modal for larger image -->
                                                    <div class="modal fade" id="imageModal{{ $product->id }}"
                                                        tabindex="-1"
                                                        aria-labelledby="imageModalLabel{{ $product->id }}"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="imageModalLabel{{ $product->id }}">Product
                                                                        Image</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body text-center">
                                                                    <img src="{{ asset('/product/' . $product->image) }}"
                                                                        alt="Product Image" class="img-fluid">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <img src="https://via.placeholder.com/80" alt="No Image Available"
                                                        class="img-thumbnail">
                                                @endif
                                            </td>

                                            <td>
                                                <a class="btn btn-sm btn-warning" href="{{ url('/update_product', $product->id) }}">Edit</a>
                                                <a class="btn btn-sm btn-danger" onclick="return confirm('Are You Sure To Delete This')"
                                                    href="{{ url('/delete_product', $product->id) }}">Delete</a>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>


                </div>
            </div>
            <!-- container-scroller -->
            <!-- plugins:js -->
            @include('admin.script')
            <!-- End custom js for this page -->
</body>

</html>
