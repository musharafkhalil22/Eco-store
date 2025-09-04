<section class="product_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>
                Our <span>products</span>
            </h2>

            <div>
                <form action="{{url('product_search')}}" method="GET">
                    @csrf
                    <input style="width: 300px;" type="text" name="search" placeholder="Search for Products & Categories">
                    <input type="submit" value="search">
                </form>
            </div>
        </div>
        <div class="row">

            
         @foreach ($products as $product)
            
         
            <div class="col-sm-6 col-md-4 col-lg-4">
                <div class="box">
                    <div class="option_container">
                        <div class="options">
                            <a href="{{url('product_details', $product->slug)}}" class="option1">
                              Product Details
                            </a>
                            
                        </div>
                    </div>
                    <div class="img-box">
                        <img src="{{ asset('/product/' . $product->image) }}" alt="">
                    </div>
                    <div class="detail-box">
                     <h5>
                         {{ $product->title }}
                     </h5>
                     <div class="price-section">
                         @if($product->discount_price)
                             <h6 class="original-price text-muted">
                                 <del>Rs{{ $product->Price }}</del>
                             </h6>
                             <h6 class="discount-price text-danger fw-bold">
                                 Rs{{ $product->discount_price }}
                             </h6>
                         @else
                             <h6 class="current-price fw-bold">
                                 Rs{{ $product->Price }}
                             </h6>
                         @endif
                     </div>
                 </div>
                 
                </div>
            </div>
            @endforeach
         </div>
         <span style="padding-top: 20px;">
            {!!$products->withQueryString()->links('pagination::bootstrap-5')!!}
         </span>
      </div>
     
    </div>
</section>
