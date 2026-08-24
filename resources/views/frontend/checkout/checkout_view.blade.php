@extends('frontend.master_dashboard')
@section('main')
@section('title')
  Checkout Page
@endsection
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Shop <span></span> Checkout
                </div>
            </div>
        </div>
      
        <div class="container mb-80 mt-50">
            <div class="row">
                <div class="col-lg-8 mb-40">
                    <h3 class="heading-2 mb-10">Checkout</h3>
                    <div class="d-flex justify-content-between">
                        <h6 class="text-body">There are products in your cart</h6>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-7">
    
    <div class="row">
        <h4 class="mb-30">Billing Details</h4>
        <form method="post" action="{{ route('checkout.store') }}">

           @csrf
            <div class="row">
                <div class="form-group col-lg-6">
                    <input type="text" required="" name="shipping_name" placeholder="User Name *" value="{{ Auth::user()->name }}">
                </div>
                <div class="form-group col-lg-6">
                    <input type="email" required="" name="shipping_email" placeholder="Email *"  value="{{ Auth::user()->email }}">
                </div>
            </div>
                           


                            <div class="row shipping_calculator">
                                <div class="form-group col-lg-6">
                                    <div class="custom_select">
                                        <select name="divison_id" class="form-control" id="divison">
                                            <option value="" >Select Division...</option>
                                            @foreach($division_data as $item)
                                              <option value="{{ $item->id }}" >{{ $item->divison_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group col-lg-6">
                                    <input required="" type="text" name="shipping_phone" placeholder="Phone*"  value="{{ Auth::user()->phone }}">
                                </div>
                            </div>

                             <div class="row shipping_calculator">
                                <div class="form-group col-lg-6">
                                    <div class="custom_select">
                                        <select name="district_id" id="districts" class="form-control">
                                           
                                             
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group col-lg-6">
                                    <input required="" type="text" name="post_code" placeholder="Post Code *">
                                </div>
                            </div>


 <div class="row shipping_calculator">
                                <div class="form-group col-lg-6">
                                    <div class="custom_select">
                                        <select name="state_id" id="states" class="form-control ">
                                           
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group col-lg-6">
                                    <input required="" type="text" name="shipping_address" placeholder="Address *"  value="{{ Auth::user()->address }}">
                                </div>
                            </div>


 

  
                            <div class="form-group mb-30">
                                <textarea rows="5" placeholder="Additional information" name="notes"></textarea>
                            </div>

 
 
                        
                    </div>
                </div>

                
<div class="col-lg-5">
<div class="border p-40 cart-totals ml-30 mb-50">
    <div class="d-flex align-items-end justify-content-between mb-30">
        <h4>Your Order</h4>
        <h6 class="text-muted">Subtotal</h6>
    </div>
    <div class="divider-2 mb-30"></div>
    <div class="table-responsive order_table checkout">
        <table class="table no-border">
            <tbody>
                @foreach($carts as $item)
                <tr>
                    <td class="image product-thumbnail"><img src="{{ asset('upload/products/thumbnails/' . $item->options->image) }}"
 alt="#"></td>
                    <td>
                        <h6 class="w-160 mb-5"><a href="shop-product-full.html" class="text-heading">{{ $item->name }}</a></h6></span>
                        <div class="product-rate-cover">

                         @if ($item->options->color !== null)
                            <strong>Color: {{ $item->options->color }}</strong>
                        @endif

                        @if ($item->options->size !== null)
                            <strong>Size: {{ $item->options->size }}</strong>
                        @endif
                             
                        </div>
                    </td>
                    <td>
                        <h6 class="text-muted pl-20 pr-20">x {{ $item->qty }}</h6>
                    </td>
                    <td>
                        <h4 class="text-brand">${{ $item->qty * $item->price }}</h4>
                    </td>
                </tr>
              @endforeach
            </tbody>
        </table>




 <table class="table no-border">
        <tbody>
            @php
           $appliedCoupon = Session::get('applied_coupon');
           @endphp
           @if(isset($appliedCoupon))
            <tr>
        <td class="cart_total_label">
            <h6 class="text-muted">Subtotal</h6>
        </td>
        <td class="cart_total_amount">
            <h6 class="text-brand text-end">${{ $cart_total }}</h6>
        </td>
    </tr>
   
    <tr>
        <td class="cart_total_label">
            <h6 class="text-muted">Coupon Name</h6>
        </td>
        <td class="cart_total_amount">
            <h6 class="text-brand text-end">{{ $appliedCoupon['coupon_name'] }}</h6>
        </td>
    </tr>

    <tr>
        <td class="cart_total_label">
            <h6 class="text-muted">Coupon Discount</h6>
        </td>
        <td class="cart_total_amount">
            <h4 class="text-brand text-end">{{ $appliedCoupon['coupon_discount'] }}%</h4>
        </td>
    </tr>

    <tr>
        <td class="cart_total_label">
            <h6 class="text-muted">Grand Total</h6>
        </td>
        <td class="cart_total_amount">
            <h4 class="text-brand text-end">${{ $appliedCoupon['total_amount'] }}</h4>
        </td>
    </tr>
          @else

              <tr>
                <td class="cart_total_label">
                    <h6 class="text-muted">Grand Total</h6>
                </td>
                <td class="cart_total_amount">
                    <h4 class="text-brand text-end">${{ $cart_total }}</h4>
                </td>
            </tr>
          @endif
        </tbody>
    </table>





    </div>
</div>
                    <div class="payment ml-30">
                        <h4 class="mb-30">Payment</h4>
                        <div class="payment_option">
                            <div class="custome-radio">
                                <input class="form-check-input" value="stripe" required="" type="radio" name="payment_option" id="exampleRadios3" checked="">
                                <label class="form-check-label" for="exampleRadios3" data-bs-toggle="collapse" data-target="#bankTranfer" aria-controls="bankTranfer">Stripe</label>
                            </div>
                            <div class="custome-radio">
                                <input class="form-check-input" value="cash"  required="" type="radio" name="payment_option" id="exampleRadios4" checked="">
                                <label class="form-check-label" for="exampleRadios4" data-bs-toggle="collapse" data-target="#checkPayment" aria-controls="checkPayment">Cash on delivery</label>
                            </div>
                            <div class="custome-radio">
                                <input class="form-check-input" value="card" required="" type="radio" name="payment_option" id="exampleRadios5" checked="">
                                <label class="form-check-label" for="exampleRadios5" data-bs-toggle="collapse" data-target="#paypal" aria-controls="paypal">Online Getway</label>
                            </div>
                        </div>
                        <div class="payment-logo d-flex">
                            <img class="mr-15" src="{{ asset('frontend/assets/imgs/theme/icons/payment-paypal.svg') }}" alt="">
                            <img class="mr-15" src="{{ asset('frontend/assets/imgs/theme/icons/payment-visa.svg') }}" alt="">
                            <img class="mr-15" src="{{ asset('frontend/assets/imgs/theme/icons/payment-master.svg') }}" alt="">
                            <img src="{{ asset('frontend/assets/imgs/theme/icons/payment-zapper.svg') }}" alt="">
                        </div>
                        <input type="submit" class="btn btn-fill-out btn-block mt-30" value="Place an Order">
                    </div>
                    </form>
                </div>
            </div>
        </div>
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> 
 <script type="text/javascript">
     $('#divison').on('change',function()
     {
         var division_id = $('#divison').val();
         $.ajax({
            url:'/ajax/get_districts/'+division_id,
            type:'GET',
            dataType:'json',
            success:function(data)
            {

                $('#districts').empty();
                $.each(data,function(key,value)
                {

                    $('#districts').append('<option value='+value.id+'>'+value.district_name+'</option>')
                });
            }//End Success
         });

     });
 </script>
 <script type="text/javascript">
     $('#districts').on('change',function()
     {
         var district_id = $('#districts').val();
         $.ajax({
            url:'/ajax/get_states/'+district_id,
            type:'GET',
            dataType:'json',
            success:function(data)
            {
              
                $('#states').empty();
                $.each(data,function(key,value)
                {

                    $('#states').append('<option value='+value.id+'>'+value.state_name+'</option>')
                });
            }//End Success
         });

     });
 </script>       

@endsection