<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use Cart;
use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Auth;
use App\Models\ShipDivison;
use App\Models\ShipDistricts;
use App\Models\ShipState;


class CartController extends Controller
{
    public function addToCart(Request $request,$id)
    {
        $product = Products::findOrFail($id);
        if($product->discount_price == NULL)
        {
            Cart::add([
                 'id'   =>  $id,
                 'name' => $request->product_name,
                 'qty'  => $request->qty,
                 'price'=> $product->selling_price,
                 'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'image' => $product->product_thumbnail,
                    'vendor_id' => $product->vendor_id,
                 ],
            ]);
        }else{
           Cart::add([
                 'id'   =>  $id,
                 'name' => $request->product_name,
                 'qty'  => $request->qty,
                 'price'=> $product->discount_price,
                 'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'image' => $product->product_thumbnail,
                    'vendor_id' => $product->vendor_id,
                 ],
            ]);
        }
        return response()->json(['success' => 'Add Product Successfully to Your Cart']);
    }//End Method
    public function productMiniCart()
    {
       $carts      = Cart::content();
       $cart_items = Cart::count();
       $cart_total = Cart::subtotal();
       
       return response()->json([           
           'carts'      => $carts,
           'cart_items' => $cart_items,
           'cart_total' => $cart_total,
       ]);

    }//End Method
    public function removeCartItem($rowId)
    {
       Cart::remove($rowId); 
       return response()->json([
           'success'   =>   'Product Removed From Cart Successfully',
       ]); 
    }//End Method
    public function addToCartDetailsProdData(Request $request,$id)
    {
        $product = Products::findOrFail($id);
        if($product->discount_price == NULL)
        {
            Cart::add([
                 'id'   =>  $id,
                 'name' => $request->product_name,
                 'qty'  => $request->qty,
                 'price'=> $product->selling_price,
                 'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'image' => $product->product_thumbnail,
                    'vendor_id' => $request->prod_vendor_id, 
                 ],
            ]);
        }else{
           Cart::add([
                 'id'   =>  $id,
                 'name' => $request->product_name,
                 'qty'  => $request->qty,
                 'price'=> $product->discount_price,
                 'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'image' => $product->product_thumbnail,
                    'vendor_id' => $request->prod_vendor_id,
                 ],
            ]);
        }
        return response()->json(['success' => 'Product Added Successfully to Your Cart']);
    }//End Method
    public function showMyCart()
    {
       return view('frontend.mycart.view_mycart');
    }//End Method
    public function showCartData()
    {
       $carts    = Cart::content();
       $cart_items = Cart::count();
       $cart_total = Cart::subtotal();
             if (Session::has('applied_coupon')) {
           $cartTotal = (float) str_replace(',', '', Cart::subtotal());
          $appliedCoupon = Session::get('applied_coupon');;
          $coupon  = Coupon::where('coupon_name', $appliedCoupon['coupon_name'])
        ->where('coupon_validity', '>=', Carbon::now()->format('Y-m-d'))
        ->first();
           Session::put('applied_coupon',
          [
           'coupon_name' => $coupon->coupon_name,
           'coupon_discount' =>  $coupon->coupon_discount,
           'discount_amount' => $cartTotal * $coupon->coupon_discount/100,
           'total_amount'    => $cartTotal - $cartTotal * $coupon->coupon_discount/100,
    ]);
        }
       
       return response()->json([           
           'carts'      => $carts,
           'cart_items' => $cart_items,
           'cart_total' => $cart_total,
       ]);
   }//End Method
   public function deleteCartItem($rowId)
   {
      $del = Cart::remove($rowId);
            if (Session::has('applied_coupon')) {
           $cartTotal = (float) str_replace(',', '', Cart::subtotal());
          $appliedCoupon = Session::get('applied_coupon');;
          $coupon  = Coupon::where('coupon_name', $appliedCoupon['coupon_name'])
        ->where('coupon_validity', '>=', Carbon::now()->format('Y-m-d'))
        ->first();
           Session::put('applied_coupon',
          [
           'coupon_name' => $coupon->coupon_name,
           'coupon_discount' =>  $coupon->coupon_discount,
           'discount_amount' => $cartTotal * $coupon->coupon_discount/100,
           'total_amount'    => $cartTotal - $cartTotal * $coupon->coupon_discount/100,
    ]);
        }
        return response()->json(['success'=>'Deleted Successfully']);
   }//End Method
   public function decrementCartItemQty($rowId)
   {
       $cart_data  = Cart::get($rowId);
       Cart::update($rowId,$cart_data->qty -1);
           if (Session::has('applied_coupon')) {
           $cartTotal = (float) str_replace(',', '', Cart::subtotal());
          $appliedCoupon = Session::get('applied_coupon');;
          $coupon  = Coupon::where('coupon_name', $appliedCoupon['coupon_name'])
        ->where('coupon_validity', '>=', Carbon::now()->format('Y-m-d'))
        ->first();
           Session::put('applied_coupon',
          [
           'coupon_name' => $coupon->coupon_name,
           'coupon_discount' =>  $coupon->coupon_discount,
           'discount_amount' => $cartTotal * $coupon->coupon_discount/100,
           'total_amount'    => $cartTotal - $cartTotal * $coupon->coupon_discount/100,
    ]);
        }
       return response()->json('decrement');
   }//End decrement
   public function incrementCartItemQty($rowId)
   {
       $cart_data  = Cart::get($rowId);
       Cart::update($rowId,$cart_data->qty + 1);
        if (Session::has('applied_coupon')) {
           $cartTotal = (float) str_replace(',', '', Cart::subtotal());
          $appliedCoupon = Session::get('applied_coupon');;
          $coupon  = Coupon::where('coupon_name', $appliedCoupon['coupon_name'])
        ->where('coupon_validity', '>=', Carbon::now()->format('Y-m-d'))
        ->first();
           Session::put('applied_coupon',
          [
           'coupon_name' => $coupon->coupon_name,
           'coupon_discount' =>  $coupon->coupon_discount,
           'discount_amount' => $cartTotal * $coupon->coupon_discount/100,
           'total_amount'    => $cartTotal - $cartTotal * $coupon->coupon_discount/100,
    ]);
        }
       return response()->json('increment');
   }//End increment
   public function applyCoupon(Request $request)
   {
   
      $coupon=Coupon::where('coupon_name',$request->coupon_name)->where('coupon_validity','>=',Carbon::now()->format('Y-m-d'))->first();
      $cartTotal = (float) str_replace(',', '', Cart::subtotal());
      if($coupon)
      {
        Session::put('applied_coupon',
          [
           'coupon_name' => $coupon->coupon_name,
           'coupon_discount' =>  $coupon->coupon_discount,
           'discount_amount' => $cartTotal * $coupon->coupon_discount/100,
           'total_amount'    => $cartTotal - $cartTotal * $coupon->coupon_discount/100,
    ]);
        return response()->json([
          'coupon_validity' => true,
          'success' => 'Coupon Applied Successfully',
        ]);
      }else{
        return response()->json(['error' => 'Invalid Coupon']);
      }
   }//End Method
   public function cashCalculations()
   {
      if(Session::has('applied_coupon'))
      {
        $appliedCoupon = Session::get('applied_coupon');
        return response()->json([
           'sub_total' => Cart::subtotal(),
          'coupon_name' => $appliedCoupon['coupon_name'],
           'coupon_discount' => $appliedCoupon['coupon_discount'],
           'discount_amount' => $appliedCoupon['discount_amount'],
           'total_amount'    => $appliedCoupon['total_amount'],
        ]);
      }else{
        return response()->json([
             'total' => Cart::subtotal(),
        ]);
      }
   }//End Method 
   public function removeCoupon()
   {
        if (Session::has('applied_coupon')) {
        // Remove the applied_coupon session data
        Session::forget('applied_coupon');

        return response()->json([
            'success' => 'Coupon Removed Successfully',
        ]);
    } else {
        return response()->json([
            'total' => Cart::subtotal(),
        ]);
    }
   }//End Method createCheckOut
   public function createCheckOut()
   {
      if(Auth::check())
      {
         if(Cart::subtotal() > 0)
         {
             $carts    = Cart::content();
             $cart_items = Cart::count();
             $cart_total = Cart::subtotal();
              $division_data = ShipDivison::orderBy('divison_name', 'asc')->get();
            return view('frontend.checkout.checkout_view',compact('carts','cart_items','cart_total','division_data'));
         }else{
           $notification  = array('message' => 'Please Choose at least one product','alert-type' => 'error');
        return redirect()->to('/')->with($notification);
         }
      }else{
        $notification  = array('message' => 'Please Login First','alert-type' => 'error');
        return redirect()->to('/login')->with($notification);
      }
   }//End Method getDistricts
   public function getDistricts($id)
   {
       $districts  =  ShipDistricts::where('divison_id',$id)->get(); 
       if($districts)
       {
           return response()->json($districts);
       }
   }//End Method 
   public function getStates($id)
   {
       $states  =  ShipState::where('district_id',$id)->get(); 
       if($states)
       {
           return response()->json($states);
       }
   }//End Method
   public function checkoutStore(Request $request)
   {
      $data['shipping_name'] = $request->shipping_name;
      $data['shipping_email'] = $request->shipping_email;
      $data['divison_id'] = $request->divison_id;
      $data['shipping_phone'] = $request->shipping_phone;
      $data['district_id'] = $request->district_id;
      $data['post_code'] = $request->post_code;
      $data['state_id'] = $request->state_id;
      $data['shipping_address'] = $request->shipping_address;
      $data['notes'] = $request->notes;
      
      $cartTotal = Cart::subtotal();

      if($request->payment_option == 'stripe')
      {
        return view('frontend.payment.stripe',compact('data','cartTotal')); 
      }else if($request->payment_option == 'card'){
        return 'Card Page';
      }else{
        return view('frontend.payment.cash',compact('data','cartTotal'));
      }
   }//End Method
}
