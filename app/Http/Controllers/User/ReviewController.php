<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function storeReview(Request $request)
    {
       Review::insert([
           'product_id' => $request->product_id,
           'user_id' => Auth::id(),
           'comment' => $request->comment,
           'rating' => $request->rating,
           'vendor_id' => $request->vendor_id,
           'created_at' => Carbon::now(),
       ]);
        $notification  = array('message' => 'Your Review Added Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
    }//End Method clientPendingReviews
    public function clientPendingReviews()
    {
        $pending_reviews =  Review::where('status',0)->latest()->get();
        return view('backend.reviews.pending_reviews',compact('pending_reviews'));
    }//End Method
     public function reviewPublish($id)
    {
        Review::findOrFail($id)->update([
           'status' => 1,
           'updated_at' => Carbon::now(),
       ]);
        $notification  = array('message' => 'Review Published Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
    }//End Method  reviewPublished
     public function reviewPublished()
    {
        $publish_reviews =  Review::where('status',1)->latest()->get();
        return view('backend.reviews.published_reviews',compact('publish_reviews'));
    }//End Method 
    public function deleteReview($id)
    {
        Review::findOrFail($id)->delete();
        $notification  = array('message' => 'Review Deleted Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
    }//End Method  pendingReview
    public function pendingReview()
    {
        $pending_reviews =  Review::where('status',0)->where('vendor_id',Auth::id())->latest()->get();
        return view('vendor.backend.reviews.pending_reviews',compact('pending_reviews'));
    }//End Method
    public function vendorReviewPublish($id)
    {
       Review::findOrFail($id)->where('vendor_id',Auth::id())->update([
           'status' => 1,
           'updated_at' => Carbon::now(),
       ]);
        $notification  = array('message' => 'Review Published Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
    } //End Method
     
     public function reviewPublishedAll()
    {
        $publish_reviews =  Review::where('status',1)->where('vendor_id',Auth::id())->latest()->get();
        return view('vendor.backend.reviews.published_reviews',compact('publish_reviews'));
    }//End Method  
      public function deleteReviewByVendor($id)
    {
        Review::findOrFail($id)->delete();
        $notification  = array('message' => 'Review Deleted Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
    }//End Method 
}	
