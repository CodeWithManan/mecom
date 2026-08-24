@extends('frontend.master_dashboard')
@section('main')
@section('title')
  Hafiz Super Store
@endsection
<style type="text/css">
    .product-cart-wrap .product-img-action-wrap .product-img-zoom a img {
        -webkit-transition: all 1.5s cubic-bezier(0, 0, 0.05, 1) !important;
        transition: all 1.5s cubic-bezier(0, 0, 0.05, 1) !important;
        height: 200px !important;
        object-fit: contain !important;
    }
</style>

       @include('frontend.home.home_slider')
        <!--End hero slider-->
        @include('frontend.home.home_features_category')
        <!--End category slider-->
        @include('frontend.home.home_banner')
        <!--End banners-->
        @include('frontend.home.home_new_products')
        <!--Products Tabs-->
        @include('frontend.home.home_features_product')
        <!--End Best Sales-->

        <!-- TV Category -->

    <section class="product-tabs section-padding position-relative">
            <div class="container">
                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                    <h3>{{ $category_skip_0->category_name }} Category </h3>
                   
                </div>
                <!--End nav-tabs-->
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                        <div class="row product-grid-4">

            
                           @foreach($category_wise_product as $item)

                                             <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".1s">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}">
                                                <img class="default-img" src="{{ asset('upload/products/thumbnails/'.$item->product_thumbnail) }}" alt="" />
                                            
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Add To Wishlist" id="{{  $item->id  }}" class="action-btn" onclick="addToWishList(this.id)" ><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" id="{{   $item->id }}" class="action-btn" onclick="addToCompare(this.id)"><i class="fi-rs-shuffle"></i></a>
                                            <a aria-label="Quick view" class="action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal" id="{{   $item->id }}" onclick="viewProduct(this.id)"><i class="fi-rs-eye"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            @php 
                                            
                                              $amount=$item->selling_price - $item->discount_price; 
                                              $discount =  ($amount/$item->selling_price) * 100;
                                              $discountedPrice = $item->selling_price - $amount;
                                            @endphp
                                            @if($item->discount_price == NULL)
                                            <span class="new">New</span>
                                            @else
                                             <span class="hot">Save {{ round($discount) }} %</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="#">{{  $item->categories->category_name }}</a>
                                        </div>
                                        <h2><a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}">{{ $item->product_name }}</a></h2>
                                        <div class="product-rate-cover">
                                        @php
                                            $count_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->latest()->get();
                                            $average_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->avg('rating');
                                        @endphp
                                        <div class="product-rate d-inline-block">
                                            @if($average_rating == 0)
                                            @elseif($average_rating == 1 || $average_rating < 2)
                                                <div class="product-rating" style="width: 20%"></div>
                                            @elseif($average_rating == 2 || $average_rating < 3)
                                                <div class="product-rating" style="width: 40%"></div>
                                            @elseif($average_rating == 3 || $average_rating < 4)
                                                <div class="product-rating" style="width: 60%"></div>
                                            @elseif($average_rating == 4 || $average_rating < 5)
                                                <div class="product-rating" style="width: 80%"></div>
                                            @elseif($average_rating == 5 || $average_rating == 5)
                                                <div class="product-rating" style="width: 100%"></div>
                                            @endif
                                        </div>
                                        <span class="font-small ml-5 text-muted"> ({{ count($count_rating) }} reviews)</span>
                                    </div>
                                        @if($item->vendor_id == NULL)
                                        <div>
                                            <span class="font-small text-muted">By <a href="vendor-details-1.html">Owner</a></span>
                                        </div>
                                        @else
                                        <div>
                                           <span class="font-small text-muted">By <a href="#">{{ $item->vendors->name }}</a>
                                           </span>
                                        </div>
                                        @endif
                                        <div class="product-card-bottom">
                                            <div class="product-price">
                                                @if($item->discount_price == NULL)
                                                <span>${{ $item->selling_price }}</span>
                                                @else
                                                <span>${{ $discountedPrice }}</span>
                                                <span class="old-price">${{ $item->selling_price }}</span>
                                                @endif
                                            </div>
                                            <div class="add-cart">
                                                <a class="add" href="shop-cart.html"><i class="fi-rs-shopping-cart mr-5"></i>Add </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          
                            @endforeach
                           



                          
                           
                        </div>
                        <!--End product-grid-4-->
                    </div>
                   
                   
                </div>
                <!--End tab-content-->
            </div>


  </section>
        <!--End TV Category -->





        <!-- Tshirt Category -->

    <section class="product-tabs section-padding position-relative">
            <div class="container">
                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                    <h3>{{ $category_skip_2->category_name }} Category </h3>
                   
                </div>
                <!--End nav-tabs-->
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                        <div class="row product-grid-4">

                          @foreach($category_wise_products_2 as $item)
                      
                                              <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".1s">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}">
                                                <img class="default-img" src="{{ asset('upload/products/thumbnails/'.$item->product_thumbnail) }}" alt="" />
                                            
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                           <a aria-label="Add To Wishlist" id="{{  $item->id  }}" class="action-btn" onclick="addToWishList(this.id)" ><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" id="{{   $item->id }}" class="action-btn" onclick="addToCompare(this.id)"><i class="fi-rs-shuffle"></i></a>
                                            <a aria-label="Quick view" class="action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal" id="{{   $item->id }}" onclick="viewProduct(this.id)"><i class="fi-rs-eye"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            @php 
                                            
                                              $amount=$item->selling_price - $item->discount_price; 
                                              $discount =  ($amount/$item->selling_price) * 100;
                                              $discountedPrice = $item->selling_price - $amount;
                                            @endphp
                                            @if($item->discount_price == NULL)
                                            <span class="new">New</span>
                                            @else
                                             <span class="hot">Save {{ round($discount) }} %</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="#">{{  $item->categories->category_name }}</a>
                                        </div>
                                        <h2><a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}">{{ $item->product_name }}</a></h2>
                                        <div class="product-rate-cover">
                                        @php
                                            $count_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->latest()->get();
                                            $average_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->avg('rating');
                                        @endphp
                                        <div class="product-rate d-inline-block">
                                            @if($average_rating == 0)
                                            @elseif($average_rating == 1 || $average_rating < 2)
                                                <div class="product-rating" style="width: 20%"></div>
                                            @elseif($average_rating == 2 || $average_rating < 3)
                                                <div class="product-rating" style="width: 40%"></div>
                                            @elseif($average_rating == 3 || $average_rating < 4)
                                                <div class="product-rating" style="width: 60%"></div>
                                            @elseif($average_rating == 4 || $average_rating < 5)
                                                <div class="product-rating" style="width: 80%"></div>
                                            @elseif($average_rating == 5 || $average_rating == 5)
                                                <div class="product-rating" style="width: 100%"></div>
                                            @endif
                                        </div>
                                        <span class="font-small ml-5 text-muted"> ({{ count($count_rating) }} reviews)</span>
                                    </div>
                                        @if($item->vendor_id == NULL)
                                        <div>
                                            <span class="font-small text-muted">By <a href="vendor-details-1.html">Owner</a></span>
                                        </div>
                                        @else
                                        <div>
                                           <span class="font-small text-muted">By <a href="#">{{ $item->vendors->name }}</a>
                                           </span>
                                        </div>
                                        @endif
                                        <div class="product-card-bottom">
                                            <div class="product-price">
                                                @if($item->discount_price == NULL)
                                                <span>${{ $item->selling_price }}</span>
                                                @else
                                                <span>${{ $discountedPrice }}</span>
                                                <span class="old-price">${{ $item->selling_price }}</span>
                                                @endif
                                            </div>
                                            <div class="add-cart">
                                                <a class="add" href="shop-cart.html"><i class="fi-rs-shopping-cart mr-5"></i>Add </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end product card-->
                            @endforeach



                            
                         
                           

                           
                        </div>
                        <!--End product-grid-4-->
                    </div>
                   
                   
                </div>
                <!--End tab-content-->
            </div>


  </section>
        <!--End Tshirt Category -->


 





        <!-- Computer Category -->

    <section class="product-tabs section-padding position-relative">
            <div class="container">
                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                    <h3>{{ $category_skip_5->category_name }} Category </h3>
                   
                </div>
                <!--End nav-tabs-->
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                        <div class="row product-grid-4">



                               @foreach($category_wise_products_3 as $item)
                      
                                              <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".1s">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}">
                                                <img class="default-img" src="{{ asset('upload/products/thumbnails/'.$item->product_thumbnail) }}" alt="" />
                                            
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                           <a aria-label="Add To Wishlist" id="{{  $item->id  }}" class="action-btn" onclick="addToWishList(this.id)" ><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" id="{{   $item->id }}" class="action-btn" onclick="addToCompare(this.id)"><i class="fi-rs-shuffle"></i></a>
                                            <a aria-label="Quick view" class="action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal" id="{{   $item->id }}" onclick="viewProduct(this.id)"><i class="fi-rs-eye"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            @php 
                                            
                                              $amount=$item->selling_price - $item->discount_price; 
                                              $discount =  ($amount/$item->selling_price) * 100;
                                              $discountedPrice = $item->selling_price - $amount;
                                            @endphp
                                            @if($item->discount_price == NULL)
                                            <span class="new">New</span>
                                            @else
                                             <span class="hot">Save {{ round($discount) }} %</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="#">{{  $item->categories->category_name }}</a>
                                        </div>
                                        <h2><a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}">{{ $item->product_name }}</a></h2>
                                        <div class="product-rate-cover">
                                        @php
                                            $count_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->latest()->get();
                                            $average_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->avg('rating');
                                        @endphp
                                        <div class="product-rate d-inline-block">
                                            @if($average_rating == 0)
                                            @elseif($average_rating == 1 || $average_rating < 2)
                                                <div class="product-rating" style="width: 20%"></div>
                                            @elseif($average_rating == 2 || $average_rating < 3)
                                                <div class="product-rating" style="width: 40%"></div>
                                            @elseif($average_rating == 3 || $average_rating < 4)
                                                <div class="product-rating" style="width: 60%"></div>
                                            @elseif($average_rating == 4 || $average_rating < 5)
                                                <div class="product-rating" style="width: 80%"></div>
                                            @elseif($average_rating == 5 || $average_rating == 5)
                                                <div class="product-rating" style="width: 100%"></div>
                                            @endif
                                        </div>
                                        <span class="font-small ml-5 text-muted"> ({{ count($count_rating) }} reviews)</span>
                                    </div>
                                        @if($item->vendor_id == NULL)
                                        <div>
                                            <span class="font-small text-muted">By <a href="vendor-details-1.html">Owner</a></span>
                                        </div>
                                        @else
                                        <div>
                                           <span class="font-small text-muted">By <a href="#">{{ $item->vendors->name }}</a>
                                           </span>
                                        </div>
                                        @endif
                                        <div class="product-card-bottom">
                                            <div class="product-price">
                                                @if($item->discount_price == NULL)
                                                <span>${{ $item->selling_price }}</span>
                                                @else
                                                <span>${{ $discountedPrice }}</span>
                                                <span class="old-price">${{ $item->selling_price }}</span>
                                                @endif
                                            </div>
                                            <div class="add-cart">
                                                <a class="add" href="shop-cart.html"><i class="fi-rs-shopping-cart mr-5"></i>Add </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end product card-->
                            @endforeach        
                        </div>
                        <!--End product-grid-4-->
                    </div>
                   
                   
                </div>
                <!--End tab-content-->
            </div>


  </section>
        <!--End Computer Category -->



 



        <section class="section-padding mb-30">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-sm-5 mb-md-0 wow animate__animated animate__fadeInUp" data-wow-delay="0">
                        <h4 class="section-title style-1 mb-30 animated animated"> Hot Deals </h4>
                        <div class="product-list-small animated animated">

                            @foreach($hot_deals as $item)
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}"><img src="{{ asset('upload/products/thumbnails/'.$item->product_thumbnail) }}" alt="" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}">{{ $item->product_name }}</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        @php
                                            $count_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->latest()->get();
                                            $average_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->avg('rating');
                                        @endphp
                                        <div class="product-rate d-inline-block">
                                            @if($average_rating == 0)
                                            @elseif($average_rating == 1 || $average_rating < 2)
                                                <div class="product-rating" style="width: 20%"></div>
                                            @elseif($average_rating == 2 || $average_rating < 3)
                                                <div class="product-rating" style="width: 40%"></div>
                                            @elseif($average_rating == 3 || $average_rating < 4)
                                                <div class="product-rating" style="width: 60%"></div>
                                            @elseif($average_rating == 4 || $average_rating < 5)
                                                <div class="product-rating" style="width: 80%"></div>
                                            @elseif($average_rating == 5 || $average_rating == 5)
                                                <div class="product-rating" style="width: 100%"></div>
                                            @endif
                                        </div>
                                        <span class="font-small ml-5 text-muted"> ({{ count($count_rating) }} reviews)</span>
                                    </div>
                                     @php                                             
                                       $amount=$item->selling_price - $item->discount_price; 
                                       $discount =  ($amount/$item->selling_price) * 100;
                                       $discountedPrice = $item->selling_price - $amount;
                                     @endphp
                                    <div class="product-price">
                                       @if($item->discount_price == NULL)
                                                <span>${{ $item->selling_price }}</span>
                                                @else
                                                <span>${{ $discountedPrice }}</span>
                                                <span class="old-price">${{ $item->selling_price }}</span>
                                                @endif
                                    </div>
                                </div>
                            </article>
                           @endforeach

                         
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-md-0 wow animate__animated animate__fadeInUp" data-wow-delay=".1s">
                        <h4 class="section-title style-1 mb-30 animated animated">  Special Offer </h4>
                        <div class="product-list-small animated animated">

                           @foreach($special_offer as $item)
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}"><img src="{{ asset('upload/products/thumbnails/'.$item->product_thumbnail) }}" alt="" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}">{{ $item->product_name }}</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        @php
                                            $count_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->latest()->get();
                                            $average_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->avg('rating');
                                        @endphp
                                        <div class="product-rate d-inline-block">
                                            @if($average_rating == 0)
                                            @elseif($average_rating == 1 || $average_rating < 2)
                                                <div class="product-rating" style="width: 20%"></div>
                                            @elseif($average_rating == 2 || $average_rating < 3)
                                                <div class="product-rating" style="width: 40%"></div>
                                            @elseif($average_rating == 3 || $average_rating < 4)
                                                <div class="product-rating" style="width: 60%"></div>
                                            @elseif($average_rating == 4 || $average_rating < 5)
                                                <div class="product-rating" style="width: 80%"></div>
                                            @elseif($average_rating == 5 || $average_rating == 5)
                                                <div class="product-rating" style="width: 100%"></div>
                                            @endif
                                        </div>
                                        <span class="font-small ml-5 text-muted"> ({{ count($count_rating) }} reviews)</span>
                                    </div>
                                     @php                                             
                                       $amount=$item->selling_price - $item->discount_price; 
                                       $discount =  ($amount/$item->selling_price) * 100;
                                       $discountedPrice = $item->selling_price - $amount;
                                     @endphp
                                    <div class="product-price">
                                       @if($item->discount_price == NULL)
                                                <span>${{ $item->selling_price }}</span>
                                                @else
                                                <span>${{ $discountedPrice }}</span>
                                                <span class="old-price">${{ $item->selling_price }}</span>
                                                @endif
                                    </div>
                                </div>
                            </article>
                            @endforeach

                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-sm-5 mb-md-0 d-none d-lg-block wow animate__animated animate__fadeInUp" data-wow-delay=".2s">
                        <h4 class="section-title style-1 mb-30 animated animated">Recently added</h4>
                        <div class="product-list-small animated animated">

                           @foreach($recently_added as $item)
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}"><img src="{{ asset('upload/products/thumbnails/'.$item->product_thumbnail) }}" alt="" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}">{{ $item->product_name }}</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        @php
                                            $count_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->latest()->get();
                                            $average_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->avg('rating');
                                        @endphp
                                        <div class="product-rate d-inline-block">
                                            @if($average_rating == 0)
                                            @elseif($average_rating == 1 || $average_rating < 2)
                                                <div class="product-rating" style="width: 20%"></div>
                                            @elseif($average_rating == 2 || $average_rating < 3)
                                                <div class="product-rating" style="width: 40%"></div>
                                            @elseif($average_rating == 3 || $average_rating < 4)
                                                <div class="product-rating" style="width: 60%"></div>
                                            @elseif($average_rating == 4 || $average_rating < 5)
                                                <div class="product-rating" style="width: 80%"></div>
                                            @elseif($average_rating == 5 || $average_rating == 5)
                                                <div class="product-rating" style="width: 100%"></div>
                                            @endif
                                        </div>
                                        <span class="font-small ml-5 text-muted"> ({{ count($count_rating) }} reviews)</span>
                                    </div>
                                     @php                                             
                                       $amount=$item->selling_price - $item->discount_price; 
                                       $discount =  ($amount/$item->selling_price) * 100;
                                       $discountedPrice = $item->selling_price - $amount;
                                     @endphp
                                    <div class="product-price">
                                       @if($item->discount_price == NULL)
                                                <span>${{ $item->selling_price }}</span>
                                                @else
                                                <span>${{ $discountedPrice }}</span>
                                                <span class="old-price">${{ $item->selling_price }}</span>
                                                @endif
                                    </div>
                                </div>
                            </article>
                            @endforeach


                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-sm-5 mb-md-0 d-none d-xl-block wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                        <h4 class="section-title style-1 mb-30 animated animated"> Special Deals </h4>
                        <div class="product-list-small animated animated">


                                @foreach($special_deals as $item)
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}"><img src="{{ asset('upload/products/thumbnails/'.$item->product_thumbnail) }}" alt="" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}">{{ $item->product_name }}</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        @php
                                            $count_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->latest()->get();
                                            $average_rating = App\Models\Review::where('product_id', $item->id)->where('status', 1)->avg('rating');
                                        @endphp
                                        <div class="product-rate d-inline-block">
                                            @if($average_rating == 0)
                                            @elseif($average_rating == 1 || $average_rating < 2)
                                                <div class="product-rating" style="width: 20%"></div>
                                            @elseif($average_rating == 2 || $average_rating < 3)
                                                <div class="product-rating" style="width: 40%"></div>
                                            @elseif($average_rating == 3 || $average_rating < 4)
                                                <div class="product-rating" style="width: 60%"></div>
                                            @elseif($average_rating == 4 || $average_rating < 5)
                                                <div class="product-rating" style="width: 80%"></div>
                                            @elseif($average_rating == 5 || $average_rating == 5)
                                                <div class="product-rating" style="width: 100%"></div>
                                            @endif
                                        </div>
                                        <span class="font-small ml-5 text-muted"> ({{ count($count_rating) }} reviews)</span>
                                    </div>
                                     @php                                             
                                       $amount=$item->selling_price - $item->discount_price; 
                                       $discount =  ($amount/$item->selling_price) * 100;
                                       $discountedPrice = $item->selling_price - $amount;
                                     @endphp
                                    <div class="product-price">
                                       @if($item->discount_price == NULL)
                                                <span>${{ $item->selling_price }}</span>
                                                @else
                                                <span>${{ $discountedPrice }}</span>
                                                <span class="old-price">${{ $item->selling_price }}</span>
                                                @endif
                                    </div>
                                </div>
                            </article>
                            @endforeach
                          
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End 4 columns-->









  <!--Vendor List -->

@include('frontend.home.home_vendor_list')


 <!--End Vendor List -->

@endsection  