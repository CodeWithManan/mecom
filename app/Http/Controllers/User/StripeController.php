<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use Cart;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Auth;
use App\Models\Order;
use App\Models\OrderItems;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderMail;

class StripeController extends Controller
{
    public function stripeOrder(Request $request)
    {
      if(Session::has('applied_coupon'))
      {
        $total_amount=Session::get('applied_coupon')['total_amount'];
      }else{
        
         $subtotal = str_replace(',', '', Cart::subtotal());
    $total_amount = round(floatval($subtotal));
      }
                  // Set your secret key. Remember to switch to your live secret key in production.
          // See your keys here: https://dashboard.stripe.com/apikeys
          
          \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

          // Token is created using Checkout or Elements!
          // Get the payment token ID submitted by the form:
          $token = $_POST['stripeToken'];

          $charge = \Stripe\Charge::create([
            'amount' => $total_amount*100,
            'currency' => 'usd',
            'description' => 'Easiest Shopping',
            'source' => $token,
            'metadata' => ['order_id' => uniqid()],
          ]);
          $order_id = Order::insertGetId([
                'user_id'     =>    Auth::id(),
                'division_id' =>   $request->division_id,
                'district_id' =>   $request->district_id,
                'state_id'    =>   $request->state_id,
                'name'       =>   $request->name,
                'email'       =>   $request->email,
                'phone'       =>   $request->phone,
                'address'     =>   $request->address,
                'post_code'   =>   $request->post_code,
                'notes'       =>   $request->notes,

                'payment_type'   =>   $charge->payment_method,
                'payment_method' =>  'Stripe',
                'transaction_id' =>   $charge->balance_transaction,
                'currency'       =>    $charge->currency,
                'amount'         =>   $total_amount,
                'order_number'   =>   $charge->metadata->order_id,
                

                'invoice_no'     => 'EOS'.mt_rand(10000000,99999999), 
                'order_date'   =>   Carbon::now()->format('d F Y'),
                'order_month'  =>   Carbon::now()->format('m'),
                'order_year'   =>   Carbon::now()->format('Y'),

                'status'           =>  'pending',
                'created_at'   =>   Carbon::now(),
          ]);
            //Email Send 
          $invoice = Order::findOrFail($order_id);
            $data = [
              'invoice_no' =>  $invoice->invoice_no,
              'amount'     =>  $invoice->amount,
              'name'       => $invoice->name,
              'email'      => $invoice->email,
            ];

            Mail::to($request->email)->send(new OrderMail($data));
          //End Email Send

          //For OrderItems Tables
         $carts      = Cart::content();
         foreach($carts as $cart)
         {
            OrderItems::insert([
              'order_id'   => $order_id,
              'product_id' => $cart->id,
              'vendor_id'  => $cart->options->vendor_id,
              'color' =>  $cart->options->color,
              'size'  =>  $cart->options->size,
              'qty'   => $cart->qty,
              'price' => $cart->price,
              'created_at'   =>   Carbon::now(),
            ]);
         }//End Foreach

         if(Session::has('applied_coupon'))
         {
             Session::forget('applied_coupon');
         }
         Cart::destroy();
          $notification  = array('message' => 'Your Order Place Successfully','alert-type' => 'success');
        return redirect()->to('/dashboard')->with($notification);

    }//End Method 
     public function cashOrder(Request $request)
    {
      if(Session::has('applied_coupon'))
      {
        $total_amount=Session::get('applied_coupon')['total_amount'];
      }else{
        $total_amount=round(Cart::subtotal());
      }
          $order_id = Order::insertGetId([
                'user_id'     =>    Auth::id(),
                'division_id' =>   $request->division_id,
                'district_id' =>   $request->district_id,
                'state_id'    =>   $request->state_id,
                'name'       =>   $request->name,
                'email'       =>   $request->email,
                'phone'       =>   $request->phone,
                'address'     =>   $request->address,
                'post_code'   =>   $request->post_code,
                'notes'       =>   $request->notes,

                'payment_type'   =>   'Cash On Delivery',
                'payment_method' =>  'Cash On Delivery',
                'currency'       =>    'usd',
                'amount'         =>   $total_amount,
                

                'invoice_no'     => 'EOS'.mt_rand(10000000,99999999), 
                'order_date'   =>   Carbon::now()->format('d F Y'),
                'order_month'  =>   Carbon::now()->format('m'),
                'order_year'   =>   Carbon::now()->format('Y'),
                'status'           =>  'pending',
                'created_at'   =>   Carbon::now(),
          ]);
           //Email Send 
          $invoice = Order::findOrFail($order_id);
            $data = [
              'invoice_no' =>  $invoice->invoice_no,
              'amount'     =>  $invoice->amount,
              'name'       => $invoice->name,
              'email'      => $invoice->email,
            ];
            Mail::to($request->email)->send(new OrderMail($data));
          //End Email Send
          //For OrderItems Tables
         $carts      = Cart::content();
         foreach($carts as $cart)
         {
            OrderItems::insert([
              'order_id'   => $order_id,
              'product_id' => $cart->id,
              'vendor_id'  => $cart->options->vendor_id,
              'color' =>  $cart->options->color,
              'size'  =>  $cart->options->size,
              'qty'   => $cart->qty,
              'price' => $cart->price,
              'created_at'   =>   Carbon::now(),
            ]);
         }//End Foreach

         if(Session::has('applied_coupon'))
         {
             Session::forget('applied_coupon');
         }
         Cart::destroy();
          $notification  = array('message' => 'Your Order Place Successfully','alert-type' => 'success');
        return redirect()->to('/dashboard')->with($notification);

    }//End Method
}
