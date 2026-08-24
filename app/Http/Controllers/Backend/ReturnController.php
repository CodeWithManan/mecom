<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderItems;
use App\Models\Order;

class ReturnController extends Controller
{
     public function returnRequest()
    {
       $return_data = Order::where('return_order',1)->orderBy('id','DESC')->get();
       return view('backend.return_orders.return_requests',compact('return_data'));
    }//End Method retunApprove
     public function returnApprove($id)
    {
       $return_data = Order::where('id',$id)->update(['return_order' =>  2]);
       $notification  = array('message' => 'Approved Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
    }//End Method  
    public function returnCompleteApprove()
    {
        $complete_return_data = Order::where('return_order',2)->orderBy('id','DESC')->get();

       return view('backend.return_orders.complete_return_requests',compact('complete_return_data'));
    }//End Method 
}
