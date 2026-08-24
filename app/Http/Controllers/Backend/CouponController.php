<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use Carbon\Carbon;

class CouponController extends Controller
{
    public function allCoupons()
    {
        $coupon_data = Coupon::latest()->get();
       return view('backend.coupons.all_coupons',compact('coupon_data'));
    }//End Method
    public function addCoupons()
    {
       return view('backend.coupons.add_coupon');
    }//End Method
    public function storeCoupons(Request $request)
    {
       Coupon::insert([
           'coupon_name'  =>   $request->coupon_name,
           'coupon_discount' => $request->coupon_discount,
           'coupon_validity' => $request->coupon_validity,
           'created_at' => Carbon::now(),
       ]);
         $notification  = array('message' => 'Added Coupon Successfully','alert-type' => 'success');
       return redirect()->route('all.coupons')->with($notification);
    }//End Method
    public function editCoupons($id)
    {
         $coupon_data = Coupon::findOrFail($id);
         return view('backend.coupons.edit_coupons',compact('coupon_data'));
    }//End Method
    public function updateCoupons(Request $request)
    {
        $id = $request->id;
        if($id)
        {
            Coupon::findOrFail($id)->update([
           'coupon_name'  =>   $request->coupon_name,
           'coupon_discount' => $request->coupon_discount,
           'coupon_validity' => $request->coupon_validity,
           'updated_at' => Carbon::now(),
            ]);
      $notification  = array('message' => 'Updated Coupon Successfully','alert-type' => 'success');
       return redirect()->route('all.coupons')->with($notification);
        }
    }//End Method
    public function deleteCoupons($id)
    {
        Coupon::findOrFail($id)->delete();
         $notification  = array('message' => 'Coupon Deleted Successfully','alert-type' => 'success');
       return redirect()->route('all.coupons')->with($notification);

    }
}
