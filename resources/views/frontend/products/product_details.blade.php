@extends('frontend.master_dashboard')
@section('main')
@section('title')
  {{ $product_data->product_name }} 
@endsection

<style type="text/css">
    .comments-area .comment-list .single-comment {
    margin: 0 !important;
}
.comments-area .comment-list {
    padding-bottom: 21px !important;
}
.comments-area .comment-list .single-comment img {
    width: 67px;
    height: 39px;
    display: block;
    object-fit: contain;
    border-radius: 0px;
}
</style>

<div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> <a href="shop-grid-right.html">{{ $product_data->categories->category_name }}</a> <span></span> {{ $product_data->subcategory->subcategory_name }}
                </div>
            </div>
        </div>
        <div class="container mb-30">
            <div class="row">
                <div class="col-xl-10 col-lg-12 m-auto">
                    <div class="product-detail accordion-detail">
                        <div class="row mb-50 mt-30">
                            <div class="col-md-6 col-sm-12 col-xs-12 mb-md-0 mb-sm-5">
                                <div class="detail-gallery">
                                    <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                                    <!-- MAIN SLIDES -->
                                    <div class="product-image-slider">
                                        @foreach($multi_image_data as $item)
                                        <figure class="border-radius-10">
                                            <img src="{{ asset('upload/products/multi-image/'.$item->photo_name) }}" alt="product image" />
                                        </figure>
                                        @endforeach
                                    </div>
                                    <!-- THUMBNAILS -->
                                    <div class="slider-nav-thumbnails">
                                         @foreach($multi_image_data as $item)
                                        <div><img src="{{ asset('upload/products/multi-image/'.$item->photo_name) }}" alt="product image" /></div>
                                         @endforeach
                                    </div>
                                </div>
                                <!-- End Gallery -->
                            </div>
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <div class="detail-info pr-30 pl-30">
                                	 @if($product_data->product_qty > 0)
                                    <span class="stock-status in-stock">       
                                        In Stock
                                     </span>
                                     @else
                                       <span class="stock-status out-stock">
                                        Out Of Stock
                                     </span>
                                     @endif

                                    <h2 class="title-detail" id="dpname">{{ $product_data->product_name }}</h2>
                                    <div class="product-detail-rating">
                                        <div class="product-rate-cover text-end">
                                            @php
                                             $count_rating = App\Models\Review::where('product_id', $product_data->id)->where('status',1)->latest()->get();
                                            $average_rating = App\Models\Review::where('product_id', $product_data->id)->where('status',1)->avg('rating');
                                            @endphp
                                            <div class="product-rate d-inline-block">
                                                @if($average_rating == 0)
                                                @elseif($average_rating == 1 || $average_rating  < 2)
                                                <div class="product-rating" style="width: 20%"></div>
                                                 @elseif($average_rating == 2 || $average_rating  < 3)
                                                <div class="product-rating" style="width: 40%"></div>
                                                 @elseif($average_rating == 3 || $average_rating  < 4)
                                                <div class="product-rating" style="width: 60%"></div>
                                                 @elseif($average_rating == 4 || $average_rating  < 5)
                                                <div class="product-rating" style="width: 80%"></div>
                                                  @elseif($average_rating == 5 || $average_rating  == 5)
                                                <div class="product-rating" style="width: 100%"></div>
                                                 @endif
                                            </div>
                                            <span class="font-small ml-5 text-muted"> ({{count($count_rating)}} reviews)</span>
                                        </div>
                                    </div>
                                    @php 

                                      $amount = $product_data->selling_price - $product_data->discount_price;
                                      $discount = round(($amount / $product_data->selling_price) * 100);
                                      $discounted_price = $product_data->selling_price - $amount; 
                                    @endphp
                                    <div class="clearfix product-price-cover">
                                        <div class="product-price primary-color float-left">
                                            @if($product_data->discount_price != NULL)
                                            <span class="current-price text-brand">${{ $discounted_price }}</span>
                                            @else
                                            <span class="current-price text-brand">${{ $product_data->selling_price }}</span>
                                            @endif
                                            <span>
                                            	@if($product_data->discount_price == NULL)
                                                <span class="save-price font-md color3 ml-15"></span>
                                                @else
                                                 <span class="save-price font-md color3 ml-15">{{ round($discount) }} % Off</span>
                                                 <span class="old-price font-md ml-15">${{ $product_data->selling_price  }}</span>
                                                @endif                                            
                                            </span>
                                        </div>
                                    </div>
                                    <div class="short-desc mb-30">
                                        <p class="font-lg">{{ $product_data->short_descp }}</p>
                                    </div>
                               
                                    @if($product_data->product_size == NULL)
                                    @else
                                    <div class="attr-detail attr-size mb-30">
                                        <strong class="mr-10" style="width:50px;">Size: </strong>
                                       <select class="form-control unicase-form-control" style=" width:170px; color: #7E7E7E;" id="dsize">
                                           <option selected="" disabled>---- Select Size ----</option>
                                            @foreach($sizes as $size)
                                            <option value="{{ $size }}">{{ ucwords($size) }}</option>
                                            @endforeach
                                       </select>
                                    </div>
                                    @endif

                                    @if($product_data->product_color == NULL)
                                    @else
                                    <div class="attr-detail attr-size mb-30">
                                        <strong class="mr-10" style="width:50px;">Color: </strong>
                                       <select class="form-control unicase-form-control" style=" width:170px; color: #7E7E7E;" id="dcolor">
                                           <option selected="" disabled>---- Select Color ----</option>
                                            @foreach($colors as $color)
                                            <option value="{{ $color }}">{{ ucwords($color) }}</option>
                                            @endforeach
                                       </select>
                                    </div>
                                    @endif
                                    <div class="detail-extralink mb-50">
                                        <div class="detail-qty border radius">
                                            <a href="#" class="qty-down"><i class="fi-rs-angle-small-down"></i></a>
                                            <input type="text" id="dqty" name="quantity" class="qty-val" value="1" min="1">
                                            <a href="#" class="qty-up"><i class="fi-rs-angle-small-up"></i></a>
                                        </div>
                                        <div class="product-extra-link2">
                                            <input type="hidden" value="{{ $product_data->id }}" id="dproduct_id">
                                             <input type="hidden" value="{{ $product_data->vendor_id }}" id="prodvendor_id">
                                            <button type="submit" class="button button-add-to-cart" onclick="addToCartDetails()"><i class="fi-rs-shopping-cart"></i>Add to cart</button>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                  </div>
                                @if($product_data->vendor_id == NULL)
                                <h6>Sold By : <span class="text-danger">Owner</span></h6>
                                @else
                                <h6>Sold By : <span class="text-danger">{{ $product_data->vendors->name }}</span></h6>
                                @endif
                                <hr>
                                <div class="font-xs">
                                    <ul class="mr-50 float-start">
                                        <li class="mb-5">Brand: <span class="text-brand">{{ $product_data->brands->brand_name }}</span></li>
                                        <li class="mb-5">Category:<span class="text-brand"> {{ $product_data->categories->category_name }} </span></li> 
                                        <li>Sub Category: <span class="text-brand">{{ $product_data->subcategory->subcategory_name }}</span></li>
                                    </ul>
                                    <ul class="float-start">
                                        <li class="mb-5">Product Code: <a href="#">{{ $product_data->product_code }}</a></li>
                                        <li class="mb-5">Tags: <a href="#" rel="tag">{{ $product_data->product_tags }}</a></li>
                                        <li>Stock:<span class="in-stock text-brand ml-5">{{ $product_data->product_qty }} Items In Stock</span>
                                        </li>
                                    </ul>
                                </div>
                                </div>
                                <!-- Detail Info -->
                            </div>
                        </div>
                        <div class="product-info">
                            <div class="tab-style3">
                                <ul class="nav nav-tabs text-uppercase">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="Description-tab" data-bs-toggle="tab" href="#Description">Description</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="Additional-info-tab" data-bs-toggle="tab" href="#Additional-info">Additional info</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="Vendor-info-tab" data-bs-toggle="tab" href="#Vendor-info">Vendor</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="Reviews-tab" data-bs-toggle="tab" href="#Reviews">Reviews ({{count($count_rating)}})</a>
                                    </li>
                                </ul>
                                <div class="tab-content shop_info_tab entry-main-content">
                                    <div class="tab-pane fade show active" id="Description">
                                        <div class="">
                                            <p>{!! $product_data->long_descp !!}</p>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="Additional-info">
                                        <table class="font-md">
                                            <tbody>
                                                <tr class="stand-up">
                                                    <th>Stand Up</th>
                                                    <td>
                                                        <p>35″L x 24″W x 37-45″H(front to back wheel)</p>
                                                    </td>
                                                </tr>
                                                <tr class="folded-wo-wheels">
                                                    <th>Folded (w/o wheels)</th>
                                                    <td>
                                                        <p>32.5″L x 18.5″W x 16.5″H</p>
                                                    </td>
                                                </tr>
                                                <tr class="folded-w-wheels">
                                                    <th>Folded (w/ wheels)</th>
                                                    <td>
                                                        <p>32.5″L x 24″W x 18.5″H</p>
                                                    </td>
                                                </tr>
                                                <tr class="door-pass-through">
                                                    <th>Door Pass Through</th>
                                                    <td>
                                                        <p>24</p>
                                                    </td>
                                                </tr>
                                                <tr class="frame">
                                                    <th>Frame</th>
                                                    <td>
                                                        <p>Aluminum</p>
                                                    </td>
                                                </tr>
                                                <tr class="weight-wo-wheels">
                                                    <th>Weight (w/o wheels)</th>
                                                    <td>
                                                        <p>20 LBS</p>
                                                    </td>
                                                </tr>
                                                <tr class="weight-capacity">
                                                    <th>Weight Capacity</th>
                                                    <td>
                                                        <p>60 LBS</p>
                                                    </td>
                                                </tr>
                                                <tr class="width">
                                                    <th>Width</th>
                                                    <td>
                                                        <p>24″</p>
                                                    </td>
                                                </tr>
                                                <tr class="handle-height-ground-to-handle">
                                                    <th>Handle height (ground to handle)</th>
                                                    <td>
                                                        <p>37-45″</p>
                                                    </td>
                                                </tr>
                                                <tr class="wheels">
                                                    <th>Wheels</th>
                                                    <td>
                                                        <p>12″ air / wide track slick tread</p>
                                                    </td>
                                                </tr>
                                                <tr class="seat-back-height">
                                                    <th>Seat back height</th>
                                                    <td>
                                                        <p>21.5″</p>
                                                    </td>
                                                </tr>
                                                <tr class="head-room-inside-canopy">
                                                    <th>Head room (inside canopy)</th>
                                                    <td>
                                                        <p>25″</p>
                                                    </td>
                                                </tr>
                                                <tr class="pa_color">
                                                    <th>Color</th>
                                                    <td>
                                                        <p>Black, Blue, Red, White</p>
                                                    </td>
                                                </tr>
                                                <tr class="pa_size">
                                                    <th>Size</th>
                                                    <td>
                                                        <p>M, S</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="tab-pane fade" id="Vendor-info">
                                        <div class="vendor-logo d-flex mb-30">
                                            <img src="assets/imgs/vendor/vendor-18.svg" alt="" />
                                            <div class="vendor-name ml-15">
                                                @if($product_data->vendor_id == NULL)
                                                <h6>
                                                    <a href="vendor-details-2.html">Owner</a>
                                                </h6>
                                                @else
                                                  <h6>
                                                    <a href="vendor-details-2.html">{{$product_data->vendors->name}}</a>
                                                </h6>
                                                @endif
                                                <div class="product-rate-cover text-end">
                                                    <div class="product-rate d-inline-block">
                                                        <div class="product-rating" style="width: 90%"></div>
                                                    </div>
                                                    <span class="font-small ml-5 text-muted"> (32 reviews)</span>
                                                </div>
                                            </div>
                                        </div>
                                       @if($product_data->vendor_id == NULL)
                                        <ul class="contact-infor mb-50">
                                            <li><img src="assets/imgs/theme/icons/icon-location.svg" alt="" /><strong>Address: </strong> <span>Owner</span></li>
                                            <li><img src="assets/imgs/theme/icons/icon-contact.svg" alt="" /><strong>Contact Seller:</strong><span>Owner</span></li>
                                        </ul>
                                 
                                        <p>Owner Short Info</p>
                                        @else
                                         <ul class="contact-infor mb-50">
                                            <li><img src="assets/imgs/theme/icons/icon-location.svg" alt="" /><strong>Address: </strong> <span>{{ $product_data->vendors->address }}</span></li>
                                            <li><img src="assets/imgs/theme/icons/icon-contact.svg" alt="" /><strong>Contact Seller:</strong><span>{{ $product_data->vendors->phone }}</span></li>
                                        </ul>
                                 
                                        <p>{{ $product_data->vendors->vendor_short_info }}</p>
                                        @endif
                                    </div>
                                    <div class="tab-pane fade" id="Reviews">
                                        <!--Comments-->
                                        <div class="comments-area">
                                            <div class="row">
                                                <div class="col-lg-8">
                                                   
                                                    @php
                                                      $review = App\Models\Review::where('product_id',$product_data->id)->limit(5)->get();
                                                    @endphp
                                                     <h4 class="mb-30">Customer questions & answers</h4>
                                                    @foreach($review as $item)
                                                    @if($item->status == 0)
                                                    @else
                                                    <div class="comment-list">
                                                        <div class="single-comment justify-content-between d-flex mb-30">
                                                            <div class="user justify-content-between d-flex">
                                                                <div class="thumb text-center">
                                                                    <img src="{{ !empty($item->user->photo) ? url('upload/user_images/'.$item->user->photo) : url('upload/no_image.jpg') }}" alt="" />
                                                                    <a href="#" class="font-heading text-brand">{{ $item->user->name }}</a>
                                                                </div>
<div class="desc">
    <div class="d-flex justify-content-between mb-10">
        <div class="d-flex align-items-center">
            <span class="font-xs text-muted">{{ Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</span>
        </div>
        <div class="product-rate d-inline-block">
            @if($item->rating == '1')
            <div class="product-rating" style="width: 20%"></div>
            @elseif($item->rating == '2')
            <div class="product-rating" style="width: 40%"></div>
            @elseif($item->rating == '3')
            <div class="product-rating" style="width: 60%"></div>
            @elseif($item->rating == '4')
            <div class="product-rating" style="width: 80%"></div>
            @elseif($item->rating == '5')
            <div class="product-rating" style="width: 100%"></div>
            @endif

        </div>
    </div>
    <p class="mb-10">{{ $item->comment }}  <a href="#" class="reply">Reply</a></p>
</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    @endforeach
                                                </div>
                                                <div class="col-lg-4">
                                                    <h4 class="mb-30">Customer reviews</h4>
                                                    <div class="d-flex mb-30">
                                                        <div class="product-rate d-inline-block mr-15">
                                                            <div class="product-rating" style="width: 90%"></div>
                                                        </div>
                                                        <h6>4.8 out of 5</h6>
                                                    </div>
                                                    <div class="progress">
                                                        <span>5 star</span>
                                                        <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">50%</div>
                                                    </div>
                                                    <div class="progress">
                                                        <span>4 star</span>
                                                        <div class="progress-bar" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%</div>
                                                    </div>
                                                    <div class="progress">
                                                        <span>3 star</span>
                                                        <div class="progress-bar" role="progressbar" style="width: 45%" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">45%</div>
                                                    </div>
                                                    <div class="progress">
                                                        <span>2 star</span>
                                                        <div class="progress-bar" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100">65%</div>
                                                    </div>
                                                    <div class="progress mb-30">
                                                        <span>1 star</span>
                                                        <div class="progress-bar" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">85%</div>
                                                    </div>
                                                    <a href="#" class="font-xs text-muted">How are ratings calculated?</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!--comment form-->
                                        <div class="comment-form">
                                            <h4 class="mb-15">Add a review</h4>
                                            @guest
                                            <p><b>For Add Review You Have To Login First ,  <a href="{{ route('login')  }}">Login Here</a></b></p>
                                            @else
                                           
                                            <div class="row">
                                                <div class="col-lg-8 col-md-12">
                                             <form class="form-contact comment_form" method="POST" action="{{ route('store.review') }}" id="commentForm">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product_data->id }}">
                                                <input type="hidden" name="vendor_id" value="{{ $product_data->vendor_id }}">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <textarea class="form-control w-100" name="comment" id="comment" cols="30" rows="9" placeholder="Write Comment" required=""></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="rating">Rating:</label>
                                                    <div class="star-rating" id="rating">
                                                        <input type="radio" id="star5" name="rating" value="1" style="display: none;" onchange="updateRating(this)">
                                                        <label for="star5" style="cursor: pointer; color: #ccc; font-size: 24px;">★</label>
                                                        
                                                        <input type="radio" id="star4" name="rating" value="2" style="display: none;" onchange="updateRating(this)">
                                                        <label for="star4" style="cursor: pointer; color: #ccc; font-size: 24px;">★</label>
                                                        
                                                        <input type="radio" id="star3" name="rating" value="3" style="display: none;" onchange="updateRating(this)">
                                                        <label for="star3" style="cursor: pointer; color: #ccc; font-size: 24px;">★</label>
                                                        
                                                        <input type="radio" id="star2" name="rating" value="4" style="display: none;" onchange="updateRating(this)">
                                                        <label for="star2" style="cursor: pointer; color: #ccc; font-size: 24px;">★</label>
                                                        
                                                        <input type="radio" id="star1" name="rating" value="5" style="display: none;" onchange="updateRating(this)">
                                                        <label for="star1" style="cursor: pointer; color: #ccc; font-size: 24px;">★</label>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <button type="submit" class="button button-contactForm">Submit Review</button>
                                                </div>
                                            </form>

                                                </div>
                                            </div>
                                            @endguest
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-60">
                            <div class="col-12">
                                <h2 class="section-title style-1 mb-30">Related products</h2>
                            </div>
                            <div class="col-12">
                                <div class="row related-products">

                                   @foreach($related_product as $item)
                                    <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                        <div class="product-cart-wrap hover-up">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}" tabindex="0">
                                                        <img class="default-img" src="{{ asset('upload/products/thumbnails/'.$item->product_thumbnail) }}" alt="" />
                                                       
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-search"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html" tabindex="0"><i class="fi-rs-heart"></i></a>
                                                    <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html" tabindex="0"><i class="fi-rs-shuffle"></i></a>
                                                </div>
                                           @php                                             
                                              $amount=$item->selling_price - $item->discount_price; 
                                              $discount =  ($amount/$item->selling_price) * 100;
                                              $discountedPrice = $item->selling_price - $amount;
                                            @endphp
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                     @if($item->discount_price == NULL)
                                            <span class="new">New</span>
                                            @else
                                             <span class="hot">Save {{ round($discount) }} %</span>
                                            @endif
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <h2><a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}" tabindex="0">{{ $item->product_name }}</a></h2>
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

                                                <div class="product-price">
                                                      @if($item->discount_price == NULL)
                                                <span>${{ $item->selling_price }}</span>
                                                @else
                                                <span>${{ $discountedPrice }}</span>
                                                <span class="old-price">${{ $item->selling_price }}</span>
                                                @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                  @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- <script>
    function updateRating(radio) {
        let labels = document.querySelectorAll('.star-rating label');
        let found = false;
        labels.forEach(function(label) {
            if (!found) {
                label.style.color = "#ffc107"; // Change color to yellow
                if (label.htmlFor === radio.id) {
                    found = true;
                }
            } else {
                label.style.color = "#ccc"; // Reset color for other stars
            }
        });
    }
</script> -->
<script type="text/javascript">
    function updateRating(radio) //radio: selected input html is coming  
    {

        var labels = document.querySelectorAll('.star-rating label');
        var found = false;
        labels.forEach(function(label)
        {
            if(!found) ///Contditions  !false == true AND !true == false
            {
               label.style.color = '#ffc107';
               if(label.htmlFor == radio.id) // if lable for == radio input id then found true else prt
               {
                 found = true;
               }

            }else{
               label.style.color = "#ccc";
            }
        })
    }
</script>


@endsection