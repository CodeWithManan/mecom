<?php
namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItems;
use Illuminate\Support\Facades\Auth;
use PDF;
use Carbon\Carbon;
  class AllUserController extends Controller
        {
        public function userAccountPage()
        {
        $id = Auth::user()->id;
        $userData = User::find($id);
        return view('frontend.userdashboard.account_details',compact('userData'));
        }//End Method userChangePassword
        public function userChangePassword()
        {
        return view('frontend.userdashboard.change_password');
        }//End Method userOrderPage
        public function userOrderPage()
        {
        $id = Auth::user()->id;
        $orders = Order::where('user_id',$id)->orderBy('id','DESC')->get();
        return view('frontend.userdashboard.user_order_page',compact('orders'));
        }//End Method 
        public function userOrderDetails($order_id)
        {
        $orders = Order::with('division','state','district','user')->where('id',$order_id)->where('user_id',Auth::user()->id)->orderBy('id','DESC')->first();
        $orderItem = OrderItems::with('products')->where('order_id',$order_id)->orderBy('id','DESC')->get();
        return view('frontend.orders.order_details',compact('orders','orderItem'));
        }//End Method 
        public function downloadInvoice($order_id)
        {
        $orders = Order::with('division','state','district','user')->where('id',$order_id)->where('user_id',Auth::user()->id)->orderBy('id','DESC')->first();
        $orderItem = OrderItems::with('products')->where('order_id',$order_id)->orderBy('id','DESC')->get(); 
        $pdf = PDF::loadView('frontend.orders.order_invoice',compact('orders','orderItem'));
        return $pdf->download('invoice.pdf');
        }//End Method 
        public function returnOrder(Request $request,$order_id)
        {
        $orders = Order::findOrFail($order_id)->update([
        'return_date' => Carbon::now()->format('d F Y'),
        'return_reason' => $request->return_reason,
        'return_order' => 1,
        ]);
        $notification  = array('message' => 'Return reason is submitted Successfully','alert-type' => 'success');
        return redirect()->route('user.orders.page')->with($notification);
        }//End Method 
        public function returnOrdersPage()
        {
        $return_orders = Order::where('user_id', Auth::user()->id)
        ->whereIn('return_order', [1, 2])->orderBy('id','DESC')
        ->get(); 
        return view('frontend.userdashboard.user_return_order_page',compact('return_orders'));
        }//End Method 
        public function userTrackOrder()
        {
        return view('frontend.userdashboard.user_track_order');
        }//End Method
        public function trackingOrder(Request $request)
        {
        $track = Order::where('invoice_no',$request->code)->first();
        if($track)
        {
        return view('frontend.tracking.order_tracking',compact('track'));
        }else{
        $notification  = array('message' => 'Invalid Inovice Number','alert-type' => 'error');
        return redirect()->back()->with($notification);
        }
        }//End Method  
    }