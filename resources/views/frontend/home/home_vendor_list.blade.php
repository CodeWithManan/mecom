<div class="container">

      <div class="section-title wow animate__animated animate__fadeIn" data-wow-delay="0">
                    <h3 class="">All Our Vendor List </h3>
                    <a class="show-all" href="{{ route('all.vendors') }}">
                        All Vendors
                        <i class="fi-rs-angle-right"></i>
                    </a>
                </div>


 <div class="row vendor-grid">
                   @foreach($vendor_data as $item)
                    <div class="col-lg-3 col-md-6 col-12 col-sm-6 justify-content-center">
                        <div class="vendor-wrap mb-40">
                            <div class="vendor-img-action-wrap">
                                <div class="vendor-img">
                                    <a href="vendor-details-1.html">
                                        <img class="default-img" src="{{ !empty($item->photo)? asset('upload/vendor_images/'.$item->photo) : asset('upload/no_image.jpg') }}" alt="" />
                                    </a>
                                </div>
                                <div class="product-badges product-badges-position product-badges-mrg">
                                    <span class="hot">Mall</span>
                                </div>
                            </div>
                            <div class="vendor-content-wrap">
                                <div class="d-flex justify-content-between align-items-end mb-30">
                                    <div>
                                        <div class="product-category">
                                            @php
        

                                              $vendor_prod_info = App\Models\Products::where('status',1)->where('vendor_id',$item->id)->get();
                                             @endphp
                                            <span class="text-muted">Since {{  $item->vendor_join }}</span>
                                        </div>
                                        <h4 class="mb-5"><a href="vendor-details-1.html">{{ $item->name }}</a></h4>
                                        <div class="product-rate-cover">
                                           
                                           <span class="font-small total-product">{{ count($vendor_prod_info) }} products</span>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="vendor-info mb-30">
                                    <ul class="contact-infor text-muted">
                                        
                                        <li><img src="{{ asset('frontend/assets/imgs/theme/icons/icon-contact.svg') }}" alt="" /><strong>Call Us:</strong><span>{{ $item->phone }}</span></li>
                                    </ul>
                                </div>
                                <a href="{{ route('vendor.details',$item->id) }}" class="btn btn-xs">Visit Store <i class="fi-rs-arrow-small-right"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    <!--end vendor card-->
                   
        
                  
                
                </div> 
            </div>