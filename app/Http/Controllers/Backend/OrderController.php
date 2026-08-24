<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\SubCategory;
use App\Models\Products;
use App\Models\Brands;
use App\Models\User;
use App\Models\MultiImag; 
use App\Models\OrderItems;
use Carbon\Carbon;
use Image;
use PDF;
use DB;

class OrderController extends Controller
{
    public function pendingOrders()
    {
    	$pending_orders_data = Order::where('status','pending')->orderBy('id','desc')->get();
    	return view('backend.orders.pending_orders',compact('pending_orders_data'));
    }//End Method
    public function orderDetails($order_id)
    {
    	 $orders = Order::with('division','state','district','user')->where('id',$order_id)->orderBy('id','DESC')->first();
      $orderItem = OrderItems::with('products')->where('order_id',$order_id)->orderBy('id','DESC')->get();
       return view('backend.orders.admin_order_details',compact('orders','orderItem'));
    }//End Method 
    public function adminConfirmedOrder()
    {
    	$pending_orders_data = Order::where('status','confirmed')->orderBy('id','desc')->get();
    	return view('backend.orders.confirmed_orders',compact('pending_orders_data'));
    }//End Method 
    public function adminProcessingOrder()
    {
    	$pending_orders_data = Order::where('status','processing')->orderBy('id','desc')->get();
    	return view('backend.orders.processing_orders',compact('pending_orders_data'));
    }//End Method 
     public function adminDeliveredOrder()
    {
        $pending_orders_data = Order::where('status','delivered')->orderBy('id','desc')->get();
        return view('backend.orders.delivered_orders',compact('pending_orders_data'));
    }//End Method 
     public function pendingToConfirm($order_id)
    {
        Order::where('id', $order_id)->update(['status' => 'confirmed']);
        $notification  = array('message' => 'Order Confirmed Successfully','alert-type' => 'success');
        return redirect()->route('admin.confirmed.order')->with($notification);    
    }//End Method confirmToProcessing
     public function confirmToProcessing($order_id)
    {
        Order::where('id', $order_id)->update(['status' => 'processing']);
        $notification  = array('message' => 'Order Processing Successfully','alert-type' => 'success');
        return redirect()->route('admin.processing.order')->with($notification);    
    }//End Method  processingToDelivered
    public function processingToDelivered($order_id)
    {
       $orderItems = OrderItems::where('order_id', $order_id)->get(); 
        foreach ($orderItems as $item) {                  ///////Decrement the quantity on delivered in products
            Products::where('id', $item->product_id)
                    ->decrement('product_qty', $item->qty);
        }
        Order::where('id', $order_id)->update(['status' => 'delivered']);
        $notification  = array('message' => 'Order Delivered Successfully','alert-type' => 'success');
        return redirect()->route('admin.delivered.order')->with($notification);    
    }//End Method 
     public function downloadAdminInvoice($order_id)
    {
      $orders = Order::with('division','state','district','user')->where('id',$order_id)->orderBy('id','DESC')->first();
      $orderItem = OrderItems::with('products')->where('order_id',$order_id)->orderBy('id','DESC')->get(); 
         $pdf = PDF::loadView('backend.orders.order_invoice',compact('orders','orderItem'));
        return $pdf->download('invoice.pdf');
    }//End Method
}
