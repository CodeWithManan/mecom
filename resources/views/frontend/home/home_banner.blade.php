@php 
   $slider_data = App\Models\Banner::all();
@endphp
<section class="banners mb-25">
    
            <div class="container">
                   
                <div class="row">
                    @foreach($slider_data as $item)
                    <div class="col-lg-4 col-md-6">
                       
                        <div class="banner-img wow animate__animated animate__fadeInUp" data-wow-delay="0">
                            
                            <img src="{{ asset('upload/banners/'.$item->banner) }}" alt="" />
                            <div class="banner-text">
                                <h4>
                                   {!! $item->banner_title !!}
                                </h4>
                                <a href="{{ $item->banner_link }}" class="btn btn-xs">Shop Now <i class="fi-rs-arrow-small-right"></i></a>
                            </div>
                           
                        </div>
                        
                    </div>
                     @endforeach
                 
                </div>
                
            </div>
            
        </section>