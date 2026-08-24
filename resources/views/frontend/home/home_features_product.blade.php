<section class="section-padding pb-5">
            <div class="container">
                <div class="section-title wow animate__animated animate__fadeIn">
                    <h3 class=""> Featured Products </h3>
                     
                </div>
                <div class="row">
                    <div class="col-lg-3 d-none d-lg-flex wow animate__animated animate__fadeIn">
                        <div class="banner-img style-2">
                            <div class="banner-text">
                                <h2 class="mb-100">Bring nature into your home</h2>
                                <a href="shop-grid-right.html" class="btn btn-xs">Shop Now <i class="fi-rs-arrow-small-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-12 wow animate__animated animate__fadeIn" data-wow-delay=".4s">
                        <div class="tab-content" id="myTabContent-1">
                            <div class="tab-pane fade show active" id="tab-one-1" role="tabpanel" aria-labelledby="tab-one-1">
                                <div class="carausel-4-columns-cover arrow-center position-relative">
                                    <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow" id="carausel-4-columns-arrows"></div>
                                    <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns">


                                      @foreach($featured_products as $item)
                                        <div class="product-cart-wrap">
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
                                                <div class="product-category">
                                                    <a href="#">{{ $item->categories->category_name }}</a>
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
                                                <div class="product-price mt-10">
                                                    @if($item->discount_price == NULL)
                                                <span>${{ $item->selling_price }}</span>
                                                @else
                                                <span>${{ $discountedPrice }}</span>
                                                <span class="old-price">${{ $item->selling_price }}</span>
                                                @endif
                                                </div>
                                                <div class="sold mt-15 mb-15">
                                                    <div class="progress mb-5">
                                                        <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                    <span class="font-xs text-heading"> Sold: 90/120</span>
                                                </div>
                                                <!-- <div class="product-extra-link2">
                                        <input type="hidden"  id="product_id">
                                        <button type="submit" class="button button-add-to-cart" onclick="addToCart()"><i class="fi-rs-shopping-cart"></i>Add to cart</button>
                                    </div> -->
                                                <!-- <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a> -->
                                            </div>
                                        </div>
                                        <!--End product Wrap-->
                                        @endforeach                                       
                                    </div>
                                </div>
                            </div>
                            <!--End tab-pane-->

                           
                        </div>
                        <!--End tab-content-->
                    </div>
                    <!--End Col-lg-9-->
                </div>
            </div>
        </section>