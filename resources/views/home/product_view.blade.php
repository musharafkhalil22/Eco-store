<section class="product_section layout_padding">
    <div class="container">
        <!-- Heading and Search -->
        <div class="heading_container heading_center">
            <div class="container">
                <form action="{{ url('search_product') }}" method="GET" class="search-form">
                    @csrf
                    <div class="input-group search-container mx-auto">
                        <!-- Search Icon -->
                        <span class="search-icon position-absolute">
                            <i class="fas fa-search"></i>
                        </span>
                        
                        <!-- Search Input -->
                        <input 
                            type="text" 
                            name="search" 
                            class="form-control search-input py-3 ps-5 rounded-pill shadow-sm" 
                            placeholder="Find products & categories..."
                            aria-label="Search"
                        >
                        
                        <!-- Search Button -->
                        <button 
                            type="submit" 
                            class="btn btn-primary search-btn rounded-pill px-4 py-3 ms-2 shadow-sm" 
                        >
                            <i class="fas fa-search me-2" ></i>Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <style>
        .search-form {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .search-input {
            transition: all 0.3s ease;
            border: 2px solid #e0e0e0;
        }
        
        .search-input:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 8px rgba(74, 144, 226, 0.2);
        }
        
        .search-icon {
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 4;
        }
        
        .search-btn {
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #ff7b00 0%, #2c2a2e 100%);
            border: none;
        }
        
        .search-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgb(255, 153, 0);
        }
        
        @media (max-width: 768px) {
            .search-container {
                flex-direction: column;
                gap: 10px;
            }
            
            .search-input {
                width: 100% !important;
                margin-bottom: 10px;
            }
            
            .search-btn {
                width: 100%;
            }
        }
        </style>

        <!-- Products Grid -->
        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="box shadow-sm rounded overflow-hidden">
                        <!-- Product Options -->
                        <div class="option_container">
                            <div class="options">
                                <a href="{{url('product_details', $product->slug)}}" class="btn btn-primary btn-sm">
                                    Product Details
                                </a>
                            </div>
                        </div>

                        <!-- Product Image -->
                        <div class="img-box text-center p-3">
                            <img src="{{ asset('/product' . $product->image) }}" alt="{{ $product->title }}" class="img-fluid rounded">
                        </div>

                        <!-- Product Details -->
                        <div class="detail-box p-3">
                            <h5 class="text-truncate">{{ $product->title }}</h5>
                            <div class="price-section mt-2">
                                @if($product->discount_price)
                                    <h6 class="original-price text-muted mb-0">
                                        <del>Rs {{ number_format($product->Price, 2) }}</del>
                                    </h6>
                                    <h6 class="discount-price text-danger fw-bold mb-0">
                                        Rs {{ number_format($product->discount_price, 2) }}
                                    </h6>
                                @else
                                    <h6 class="current-price text-success fw-bold mb-0">
                                        Rs {{ number_format($product->Price, 2) }}
                                    </h6>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {!! $products->withQueryString()->links('pagination::bootstrap-5') !!}
        </div>
    </div>
</section>

<!-- Styling for Search Bar -->
<style>
    .input-group {
        max-width: 600px;
        margin: 0 auto;
    }

    .input-group .form-control {
        border-radius: 0.5rem;
        padding: 10px;
        font-size: 16px;
    }

    .input-group .input-group-text {
        border-radius: 0.5rem;
        background-color: #007bff;
        color: white;
        font-size: 16px;
    }

    /* Optional: Add hover effect on search button */
    .input-group .input-group-text:hover {
        background-color: #0056b3;
    }
</style>

