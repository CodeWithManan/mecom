@extends('frontend.master_dashboard')
@section('main')
@section('title')
  Cash Page
@endsection
<style>
    /**
 * The CSS shown here will not be introduced in the Quickstart guide, but shows
 * how you can use CSS to style your Element's container.
 */
.StripeElement {
  box-sizing: border-box;
  height: 40px;
  padding: 10px 12px;
  border: 1px solid transparent;
  border-radius: 4px;
  background-color: white;
  box-shadow: 0 1px 3px 0 #e6ebf1;
  -webkit-transition: box-shadow 150ms ease;
  transition: box-shadow 150ms ease;
}
.StripeElement--focus {
  box-shadow: 0 1px 3px 0 #cfd7df;
}
.StripeElement--invalid {
  border-color: #fa755a;
}
.StripeElement--webkit-autofill {
  background-color: #fefde5 !important;}
</style>
<div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Shop <span></span> Cash On Delivery
                </div>
            </div>
        </div>
 <div class="container mb-30 mt-50">
        <div class="row">
            <div class="col-md-6">
                <div class="border p-40 cart-totals ml-30 mb-50">
                    <div class="d-flex align-items-end justify-content-between mb-30">
                        <h4>Your Order Detail</h4>
                    </div>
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
            <h6 class="text-brand text-end">${{ $cartTotal }}</h6>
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
                    <h4 class="text-brand text-end">${{ $cartTotal }}</h4>
                </td>
            </tr>
          @endif
        </tbody>
    </table> 
            </div>
        </div>
   
            <div class="col-md-6">
                 <div class="border p-40 cart-totals ml-30 mb-50">
                    <div class="d-flex align-items-end justify-content-between mb-30">
                        <h4>Make Cash Payment</h4>
                    </div>
      <form action="{{ route('cash.order') }}" method="post" >
                            @csrf
                            <input type="hidden" name="name" value="{{ $data['shipping_name'] }}">
                            <input type="hidden" name="email" value="{{ $data['shipping_email'] }}">
                            <input type="hidden" name="division_id" value="{{ $data['divison_id'] }}">
                            <input type="hidden" name="phone" value="{{ $data['shipping_phone'] }}">
                            <input type="hidden" name="district_id" value="{{ $data['district_id'] }}">
                            <input type="hidden" name="post_code" value="{{ $data['post_code'] }}">
                            <input type="hidden" name="state_id" value="{{ $data['state_id'] }}">
                            <input type="hidden" name="address" value="{{ $data['shipping_address'] }}">
                            <input type="hidden" name="notes" value="{{ $data['notes'] }}">
                        <br>
                        <button class="btn btn-primary">Submit Payment</button>
                        </form>


</div>
 </div>
            </div>
        </div> 
        </div>

           




    
@endsection