<!DOCTYPE html>
<html>

<head>
    <style>
        .product-image-wrapper {
            position: relative;
            overflow: hidden;
            border: 2px solid #ddd;
            padding: 10px;
            border-radius: 10px;
            background: #f9f9f9;
            cursor: zoom-in;
        }

        .product-image {
            width: 100%;
            transition: transform 0.4s ease-in-out;
        }

        .product-image-wrapper:hover .product-image {
            transform: scale(1.5);
            cursor: zoom-out;
        }
    </style>
    @include('home.css')

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    
    <link rel="stylesheet" type="text/css" href="home/css/bootstrap.css" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="home/css/style.css" rel="stylesheet" />
    <link href="home/css/responsive.css" rel="stylesheet" />
    <title>Product Details</title>
</head>

<body>
    

    <div class="hero_area">
        <!-- header section starts -->
        @include('home.header')
        <!-- end header section -->

        <!-- Product Details Section -->
        <section class="product-detail py-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <div class="product-image-wrapper">
                            <img id="product-image" src="{{ asset('product/' . $product->image) }}" 
                                alt="{{ $product->title }}" class="img-fluid product-image shadow rounded">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h2 class="product-title text-primary">{{ $product->title }}</h2>
                        <p class="product-description text-muted">{{ $product->description }}</p>

                        <!-- Price Section -->
                        <div class="price-section mt-3">
                            @if ($product->discount_price)
                                <p class="original-price text-muted">
                                    <del>Rs {{ number_format($product->Price, 2) }}</del>
                                </p>
                                <p class="discount-price text-danger fw-bold">
                                    Rs {{ number_format($product->discount_price, 2) }}
                                </p>
                            @else
                                <p class="price text-success fw-bold">
                                    Rs {{ number_format($product->Price, 2) }}
                                </p>
                            @endif
                        </div>

                        <!-- Category -->
                        <p class="category mt-3">
                            <strong>Category:</strong> {{ $product->catagory }}
                        </p>

                        <!-- Quantity -->
                        <p class="stock-quantity">
                            <strong>In Stock:</strong> {{ $product->quantity }} available
                        </p>

                        <!-- Add to Cart & Buy Now Buttons -->
                        <form action="{{ url('add_cart', $product->id) }}" method="POST">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" class="form-control w-25 mb-3">
                            <button type="submit" class="btn btn-primary">Add to Cart</button>
                        </form>
                        
                        <a href="{{url('buyProduct/' .$product->id)}}" class="btn btn-success mt-2">Buy Now</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- footer -->
        @include('home.footer')

        <div class="cpy_">
            <p class="mx-auto">© 2024 All Rights Reserved By MK-Tech<br>
                
                Developed by <a href="https://www.linkedin.com/in/musharaf-khalil-03911433b/" target="_blank">Musharaf Khalil - MK Tech</a>
            </p>
        </div>
    </div>

    <!-- Scripts -->
    <script src="home/js/jquery-3.4.1.min.js"></script>
    <script src="home/js/popper.min.js"></script>
    <script src="home/js/bootstrap.js"></script>
    <script src="home/js/custom.js"></script>

    <!-- SweetAlert Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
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
</body>

</html>
