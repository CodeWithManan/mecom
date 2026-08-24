<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WishLists;
use App\Models\Products;
use Carbon\Carbon;
use Auth;

class WishListController extends Controller
{
    public function addToWishList(Request $request,$product_id)
    {
        if(Auth::check())
        {
            $exists = WishLists::where('user_id',Auth::user()->id)->where('product_id',$product_id)->first();
            if($exists)
            {
                return response()->json([
               'error'  =>   'Product Already Added To Your Wishlist',
            ]);
            }else{
              WishLists::insert([
                 'user_id' => Auth::user()->id,
                 'product_id'  => $product_id,
                 'created_at'  => Carbon::now(),  
              ]);
              $qty = WishLists::where('user_id',Auth::user()->id)->get();
               return response()->json([
               'success'  =>   'Product Added To Your Wishlist',
               'wishQty'  =>  count($qty),
            ]);
            }
        }else{
            return response()->json([
               'error'  =>   'Please Login First ',
            ]);
        }
    }//End Method

    public function showWishList()
    {
        return view('frontend.wishlist.view_wishlist');
    }//End Method
    public function getWishListData()
    {
        $wishlist_data = WishLists::with('products')->where('user_id',Auth::user()->id)->get();
        return response()->json([
           'product' => $wishlist_data,
        ]);
    }//End Method
    public function removeWishListItem($pid)
    {
        $del=WishLists::where('user_id',Auth::user()->id)->where('product_id',$pid)->delete();
        if($del)
        {
            return response()->json([
                    'success' => 'Product Deleted Successfully From Your WishList',
            ]);
        }
    }//End Method
}
