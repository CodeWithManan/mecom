<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Products;
use App\Models\Brands;
use App\Models\User;
use App\Models\MultiImag;

class IndexController extends Controller
{
    public function index()
    {
         $featured_products = Products::where('featured',1)->where('status',1)->get();

        //sHOW cATEGORY Wise Products on the main page
        $category_skip_0 = Category::skip(0)->first();
        $category_wise_product  =  Products::where('category_id',$category_skip_0->id)->where('status',1)->limit(5)->get();

        $category_skip_2 = Category::skip(2)->first();
        $category_wise_products_2  =  Products::where('category_id',$category_skip_2->id)->where('status',1)->limit(5)->get();
      
       $category_skip_5 = Category::skip(5)->first();
       $category_wise_products_3  =  Products::where('category_id',$category_skip_5->id)->where('status',1)->limit(5)->get();

        //Deals
        $hot_deals = Products::where('hot_deals',1)->where('status',1)->limit(3)->get();
        $special_offer = Products::where('special_offer',1)->where('status',1)->limit(3)->get();
        $recently_added = Products::where('status',1)->orderBy('id','DESC')->limit(3)->get();
        $special_deals = Products::where('status',1)->where('special_deals',1)->orderBy('id','DESC')->limit(3)->get();
          //Vendor Data
          $vendor_data = User::where('role','vendor')->where('status','active')->limit(4)->get();
        return view('frontend.index',compact('featured_products','category_skip_0','category_wise_product','category_skip_2','category_wise_products_2','category_skip_5','category_wise_products_3','hot_deals','special_offer','recently_added','special_deals','vendor_data'));
    }//End method
    public function productDetail($id,$slug)
    {
       $product_data = Products::findOrFail($id);
       $multi_image_data = MultiImag::where('product_id',$product_data->id)->get();
       $sizes = explode(',',$product_data->product_size);
       $colors = explode(',',$product_data->product_color);

       //Show Related / Same Category Products  
       $related_product = Products::where('category_id',$product_data->category_id)->where('id','!=',$product_data->id)->where('status',1)->get();
       return view('frontend.products.product_details',compact('product_data','sizes','colors','multi_image_data','related_product'));
    }//End Method
    public function vendorDetail($id)
    {
        $vendor_info=User::find($id);
        $vendor_products = Products::where('vendor_id',$id)->where('status',1)->get();
        return view('frontend.vendor.vendor_details',compact('vendor_products','vendor_info'));
    }//End Method
    public function allVendors()
    {
       $vendor_data = User::where('role','vendor')->where('status','active')->orderBy('id','DESC')->get();
        return view('frontend.vendor.all_vendors',compact('vendor_data'));
    }//End Method
     public function catWiseProd($id,$slug)
     {
        $cat_wise_product=Products::where('category_id',$id)->where('status',1)->orderBy('id','DESC')->get();
        $categories = Category::orderBy('category_name','ASC')->get();
        $cat_name = Category::where('id',$id)->first();
        $new_products = Products::orderBy('id','DESC')->limit(3)->get(); 
        return view('frontend.products.cat_wise_prods_view',compact('cat_wise_product','categories','cat_name','new_products'));
     }//End Method
     public function subCatWiseProd($id)
     {
        $subcat_wise_product=Products::where('subcategory_id',$id)->where('status',1)->orderBy('id','DESC')->get();
        $sub_categories = SubCategory::orderBy('subcategory_name','ASC')->get();
        $subcat_name = SubCategory::where('id',$id)->first();
        $new_products = Products::orderBy('id','DESC')->limit(3)->get();
        $categories = Category::orderBy('category_name','ASC')->get();
        return view('frontend.products.subcat_wise_prods_view',compact('subcat_wise_product','sub_categories','subcat_name','new_products','categories'));
     }//End Method'
 public function productViewAjax($pid)
{

    $model_product = Products::with('categories','brands')->where('id',$pid)->first();
    $sizes = explode(',', $model_product->product_size);
    $colors = explode(',', $model_product->product_color);
    
     // return response()->json($model_product);
    return response()->json([
        'size' =>  $sizes,
        'color' =>  $colors,
        'product' => $model_product,
    ]);
}//End Method
     public function searchProduct(Request $request)
    {
        $request->validate(['search'=> 'required']);
        $item = $request->search;
        $categories = Category::orderBy('category_name','ASC')->get();
        $search_products = Products::where('product_name', 'LIKE', "%$item%")->get();
        $new_products = Products::orderBy('id','DESC')->limit(3)->get(); 
        return view('frontend.products.searching_products', compact('item', 'search_products','categories','new_products'));
    }//End Method
    public function searchProductList(Request $request)
    {
       $request->validate(['search' => 'required']);
       $item = $request->search;
       $search_products = Products::where('product_name', 'LIKE', "%$item%")->select('product_name','product_slug','product_thumbnail','selling_price','id')->limit(6)->get();
       return view('frontend.products.searching_products_list', compact('search_products'));
    }

}
