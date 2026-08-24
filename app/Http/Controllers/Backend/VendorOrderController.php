<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderItems;
use App\Models\Order;
use App\Models\Products;
use App\Models\Brands;
use App\Models\User;
use App\Models\MultiImag;
use Carbon\Carbon;
use Image;
use Auth;

class VendorOrderController extends Controller
{
    public function vendorPendingOrders()
    {
      $vendorId = Auth::user()->id;

    $vendor_pending_orders = Order::with(['order_items' => function ($query) use ($vendorId) {
        $query->where('vendor_id', $vendorId);
    }])->orderBy('id','DESC')->get();


    return view('vendor.backend.orders.pending_orders', compact('vendor_pending_orders'));
       // $vendor_pending_orders=OrderItems::with('orders')->where('vendor_id',Auth::user()->id)->orderBy('id','desc')->get();
       // return view('vendor.backend.orders.pending_orders',compact('vendor_pending_orders'));
    }//End Method vendorReturnOrders
      public function vendorReturnOrders()
    {
     $vendor_return_orders = OrderItems::select('vendor_id', 'order_id')
    ->where('vendor_id', Auth::user()->id)
    ->orderByDesc('id')
    ->groupBy('vendor_id', 'order_id')
    ->get();
       
       return view('vendor.backend.orders.return_orders',compact('vendor_return_orders'));
    }//End Method 
     public function vendorCompleteReturnOrders()
    {
       $vendor_complete_return_orders=OrderItems::with('orders')->where('vendor_id',Auth::user()->id)->orderBy('id','desc')->get();
       return view('vendor.backend.orders.complete_return_orders',compact('vendor_complete_return_orders'));
    }//End Method vendorOrdersDetail
     public function vendorOrdersDetail($order_id)
    {
       $orders = Order::with('division','state','district','user')->where('id',$order_id)->orderBy('id','DESC')->first();
      $orderItem = OrderItems::with('products')->where('order_id',$order_id)->orderBy('id','DESC')->get();
       return view('vendor.backend.orders.vendor_order_details',compact('orders','orderItem'));
    }//End Method 
}
