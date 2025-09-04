<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    @include('admin.css')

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
                        <h2 class="text-center mb-4 text-primary">Add Product</h2>
                        <form action="{{url('/add_product')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                          <!-- Product Title -->
                          <div class="mb-3">
                            <label for="productTitle" class="form-label fw-bold">Product Title</label>
                            <input style="color: black" type="text"
                                   class="form-control bg-light border border-primary shadow-sm rounded"
                                   id="productTitle" 
                                   name="title" 
                                   placeholder="Write a Product Title" 
                                   required>
                          </div>


                          <!-- Product Slug -->
                          <div class="mb-3">
                            <label for="productTitle" class="form-label fw-bold">Product Slug</label>
                            <input style="color: black" type="text"
                                   class="form-control bg-light border border-primary shadow-sm rounded"
                                   id="productTitle" 
                                   name="title" 
                                   placeholder="Write a Product Slug" 
                                   required>
                          </div>

                      
                          <!-- Product Description -->
                          <div class="mb-3">
                            <label for="productDescription" class="form-label fw-bold">Product Description</label>
                            <textarea style="color: black" class="form-control bg-light border border-primary shadow-sm rounded" 
                                      id="productDescription" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="Write a Description" 
                                      required></textarea>
                          </div>
                      
                          <!-- Product Price -->
                          <div class="mb-3">
                            <label for="productPrice" class="form-label fw-bold">Product Price</label>
                            <input style="color: black" type="number"
                                   class="form-control bg-light border border-primary shadow-sm rounded"
                                   id="productPrice" 
                                   name="price" 
                                   min="0" 
                                   placeholder="Write a Product Price" 
                                   required>
                          </div>
                      
                          <!-- Discounted Price -->
                          <div class="mb-3">
                            <label for="discountedPrice" class="form-label fw-bold">Discounted Price</label>
                            <input style="color: black" type="number"
                                   class="form-control bg-light border border-primary shadow-sm rounded"
                                   id="discountedPrice" 
                                   name="dis_price" 
                                   min="0" 
                                   placeholder="Write a Discounted Price">
                          </div>
                      
                          <!-- Product Quantity -->
                          <div class="mb-3">
                            <label for="productQuantity" class="form-label fw-bold">Product Quantity</label>
                            <input style="color: black" type="number"
                                   class="form-control bg-light border border-primary shadow-sm rounded"
                                   id="productQuantity" 
                                   name="quantity" 
                                   min="0" 
                                   placeholder="Write a Product Quantity" 
                                   required>
                          </div>
                      
                          <!-- Product Category -->
                          <div class="mb-3">
                            <label for="productCategory" class="form-label fw-bold">Product Category</label>
                            <select class="form-select bg-light border border-primary shadow-sm rounded"
                                    id="productCategory" 
                                    name="catagory" 
                                    required>
                              <option value="">Select a Category</option>
                              @foreach ($catagory as $catagory)
                                  
                              <option style="color: black" value="{{$catagory->catagory_name}}">{{$catagory->catagory_name}}</option>

                              @endforeach
                            </select>
                          </div>
                      
                          <!-- Product Image -->
                          <div class="mb-3">
                            <label for="productImage" class="form-label fw-bold">Product Image</label>
                            <input type="file"
                                   class="form-control bg-light border border-primary shadow-sm rounded"
                                   id="productImage" 
                                   name="image" 
                                   required>
                          </div>
                      
                          <!-- Submit Button -->
                          <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm">Add Product</button>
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
