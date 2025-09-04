<!DOCTYPE html>
<html>

<head>
    
    <!-- Basic -->
   

    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="" />
    <title>Cart</title>

    <!-- Bootstrap CSS -->
    

    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    @include('home.css')
</head>

<body>
    <div class="hero_area">
        @include('sweetalert::alert')

        <!-- header section -->
        @include('home.header')
        <!-- end header section -->

        <!-- Product Details Section -->
        <section class="product-detail py-5">
            <div class="container">
                <div class="container my-5">
                    <h1 class="text-center mb-4">Your Shopping Cart</h1>

                    <!-- Cart Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered text-center">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th>Image</th>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $total = 0; ?>
                                @foreach ($cart as $cart)
                                    <tr>
                                        <td>
                                            <img src="{{ asset('product/' . $cart->image) }}" alt="Product 1"
                                                class="img-thumbnail" style="width: 80px; height: 80px;">
                                        </td>
                                        <td>{{ $cart->product_title }}</td>
                                        <td>Rs {{ $cart->price }}</td>
                                        <td>{{ $cart->quantity }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-danger"
                                                onclick="confirmRemove('{{ url('remove_cart', $cart->id) }}')">Remove</button>
                                        </td>
                                    </tr>
                                    <?php $total += $cart->price; ?>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary Section -->
                    <div class="row mt-4">
                        <div class="col-md-8">
                            <button class="btn btn-outline-primary" onclick="confirmCheckout('{{ url('cash_order') }}')">
                                <i class="fas fa-arrow-left"></i> Buy it Now
                            </button>
                        </div>
                        <div class="col-md-4 text-right">
                            <div class="card p-3">
                                <p><strong>Total :</strong> 
                                    <span style="color: #ff5733; font-weight: bold;">Rs {{ $total }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- footer -->
                @include('home.footer')

                <div class="cpy_">
                    <p class="mx-auto">© 2024 All Rights Reserved By MK-Tech<br>
                        
                        Developed by <a href="https://www.linkedin.com/in/musharaf-khalil-03911433b/" target="_blank">Musharaf Khalil - MK Tech</a>
                    </p>
                </div>
            </div>
        </section>

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // Remove item confirmation
            function confirmRemove(url) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to remove this item from your cart?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Remove it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            }

            // Checkout confirmation
            function confirmCheckout(url) {
                Swal.fire({
                    title: 'Proceed to Checkout',
                    text: "Are you sure you want to proceed with this purchase?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Proceed',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            }

            // Session success message
            @if (session()->has('message'))
                Swal.fire({
                    title: 'Success!',
                    text: '{{ session()->get('message') }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            @endif
        </script>

        @include('home.script')
    </div>
</body>

</html>

