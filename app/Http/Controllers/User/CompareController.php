<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Compare;
use App\Models\Products;
use Carbon\Carbon;
use Auth;

class CompareController extends Controller
{
    public function addToCompare(Request $request,$product_id)
    {
       if(Auth::check())
        {
            $exists = Compare::where('user_id',Auth::user()->id)->where('product_id',$product_id)->first();

            if($exists)
            {
                return response()->json([
               'error'  =>   'Product Already Added To Compare',
            ]);
            }else{
              $data = Compare::insert([
                 'user_id' => Auth::user()->id,
                 'product_id'  => $product_id,
                 'created_at'  => Carbon::now(),  
              ]);
               $count = Compare::where('user_id',Auth::user()->id)->get();
               return response()->json([
               'success'  =>   'Product Added To Compare',
               'count'    => count($count),
            ]);
            }
        }else{
            return response()->json([
               'error'  =>   'Please Login First ',
            ]);
        }
    }//End Method
    public function showCompareList()
    {
         return view('frontend.comparelist.view_compares');
    }//End Method
    public function showCompareProducts()
    {
       $compare_data = Compare::with('products')->where('user_id',Auth::user()->id)->get();
       return response()->json($compare_data);
    }//End METHOD
    public function deleteCompareItem(Request $request,$compare_id)
    {
        $comp_data = Compare::where('id',$compare_id)->delete();
        $comp_count = Compare::where('user_id',Auth::user()->id)->get();
        return response()->json(['success' => 'Deleted Successfully','count'=> count($comp_count)]);
    }
}
