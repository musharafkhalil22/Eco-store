<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- External CSS -->
    

    <!-- Additional Admin CSS -->
    @include('admin.css')

    <!-- Inline CSS -->
    <style>
        .div_center {
            text-align: center;
            padding-top: 40px;
        }
    </style>
</head>


<body>
    <div class="container-scroller">
        <div class="row p-0 m-0 proBanner" id="proBanner">
            <div class="col-md-12 p-0 m-0">
                <div class="card-body card-body-padding d-flex align-items-center justify-content-between">
                    <div class="ps-lg-1">
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="mb-0 font-weight-medium me-3 buy-now-text">Free 24/7 customer support, updates,
                                and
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
                        <h2 class="text-center mb-4 text-primary">Update Product</h2>
                        <form action="{{ url('/update_product_confirm',$product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- Product Title -->
                            <div class="mb-3">
                                <label for="productTitle" class="form-label fw-bold">Product Title</label>
                                <input style="color: black" type="text"
                                    class="form-control bg-light border border-primary shadow-sm rounded"
                                    id="productTitle" name="title" placeholder="Write a Product Title" required value="{{$product->title}}">
                            </div>

                            <!-- Product Slug -->
                            <div class="mb-3">
                                <label for="productTitle" class="form-label fw-bold">Product Slug</label>
                                <input style="color: black" type="text"
                                    class="form-control bg-light border border-primary shadow-sm rounded"
                                    id="productTitle" name="title" placeholder="Write a Product Slug" required value="{{$product->slug}}">
                            </div>

                            <!-- Product Description -->
                            <div class="mb-3">
                                <label for="productDescription" class="form-label fw-bold">Product Description</label>
                                <textarea style="color: black" class="form-control bg-light border border-primary shadow-sm rounded" 
                                          id="productDescription"
                                          name="description" 
                                          rows="3" 
                                          placeholder="Write a Description" 
                                          required>{{$product->description}}</textarea>
                            </div>
                            

                            <!-- Product Price -->
                            <div class="mb-3">
                                <label for="productPrice" class="form-label fw-bold">Product Price</label>
                                <input style="color: black" type="number"
                                    class="form-control bg-light border border-primary shadow-sm rounded"
                                    id="productPrice" name="price" min="0" placeholder="Write a Product Price"
                                    required value="{{$product->Price}}">
                            </div>

                            <!-- Discounted Price -->
                            <div class="mb-3">
                                <label for="discountedPrice" class="form-label fw-bold">Discounted Price</label>
                                <input style="color: black" type="number"
                                    class="form-control bg-light border border-primary shadow-sm rounded"
                                    id="discountedPrice" name="dis_price" min="0"
                                    placeholder="Write a Discounted Price" value="{{$product->discount_price}}">
                            </div>

                            <!-- Product Quantity -->
                            <div class="mb-3">
                                <label for="productQuantity" class="form-label fw-bold">Product Quantity</label>
                                <input style="color: black" type="number"
                                    class="form-control bg-light border border-primary shadow-sm rounded"
                                    id="productQuantity" name="quantity" min="0"
                                    placeholder="Write a Product Quantity" required value="{{$product->quantity}}">
                            </div>

                            <!-- Product Category -->
                            <div class="mb-3">
                                <label for="productCategory" class="form-label fw-bold">Product Category</label>
                                <select class="form-select bg-light border border-primary shadow-sm rounded"
                                    id="productCategory" name="catagory" required value="">
                                    <option style="color: black" value="{{$product->catagory}}">{{$product->catagory}}</option>
                                    @foreach ($catagory as $catagory)
                                    <option style="color: black" value="{{$catagory->catagory_name}}">{{$catagory->catagory_name}}</option>
                                    @endforeach
                                    {{-- @foreach ($catagory as $catagory)
                                  
                              <option value="{{$catagory->catagory_name}}">{{$catagory->catagory_name}}</option>

                              @endforeach --}}
                                </select>
                            </div>

                            <!-- Product Image -->
                            <div class="mb-3">
                                <label for="productImage" class="form-label fw-bold">Current Product Image</label>
                                <img height="100" width="100" src="{{asset('/product/'. $product->image)}}" alt="">
                            </div>

                            <div class="mb-3">
                                <label for="productImage" class="form-label fw-bold">Update Product Image</label>
                                <input type="file"
                                       class="form-control bg-light border border-primary shadow-sm rounded"
                                       id="productImage" 
                                       name="image" 
                                       >
                              </div>

                            <!-- Submit Button -->
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm">Update
                                    Product</button>
                            </div>
                        </form>
                    </div>



                </div>
            </div>
            <!-- container-scroller -->
            <!-- plugins:js -->
            @include('admin.script')
            <!-- End custom js for this page -->

        </div>
    </div>
</body>

</html>
