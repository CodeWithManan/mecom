<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brands;
use Carbon\Carbon;
use Image;

class BrandController extends Controller
{
    public function allBrands()
    {
    	$brand_data = Brands::latest()->get();
        return view('backend.brands.all_brands',compact('brand_data'));
    }//End Method
    public function addBrands()
    {
    	return view('backend.brands.add_brand');
    }//END mETOD
    public function storeBrands(Request $request)
    {
    	if($request->file('brand_image'))
    	{
    		$image = $request->file('brand_image');
    		$image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
    		Image::make($image)->resize(300,300)->save('upload/brand_images/'.$image_name);
    		Brands::insert([
                'brand_name'    =>    $request->brand_name,
                'brand_slug'    =>    strtolower(str_replace(' ', '-', $request->brand_name)),
                'brand_image'   =>    $image_name,
                'created_at'    =>    Carbon::now(), 
    		]);
        $notification  = array('message' => 'Added Brand Successfully','alert-type' => 'success');
        return redirect()->route('all.brands')->with($notification);	
    	}
    }//End Method
    public function editBrands($id)
    {
       $brand_data=Brands::find($id);
       return view('backend.brands.edit_brands',compact('brand_data'));
    }//End Method
    public function updateBrand(Request $request)
    {
    	$old_image = $request->old_image;
    	$id = $request->id;
    	if($request->file('brand_image'))
    	{
    		$image = $request->file('brand_image');
    		$image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
    		Image::make($image)->resize(300,300)->save('upload/brand_images/'.$image_name);
    		Brands::findOrFail($id)->update([
                'brand_name'    =>    $request->brand_name,
                'brand_slug'    =>    strtolower(str_replace(' ', '-', $request->brand_name)),
                'brand_image'   =>    $image_name,
                'updated_at'    =>    Carbon::now(), 
    		]);
        $notification  = array('message' => 'Added Brand with Image Successfully','alert-type' => 'success');
        return redirect()->route('all.brands')->with($notification);	
    	}else{
    		Brands::find($id)->update([
                'brand_name'    =>    $request->brand_name,
                'brand_slug'  	  =>    strtolower(str_replace(' ', '-', $request->brand_name)),
                'updated_at'    =>    Carbon::now(), 
    		]);
        $notification  = array('message' => 'Added Brand without Image Successfully','alert-type' => 'success');
         return redirect()->route('all.brands')->with($notification);
    	}
    }//End Method
    public function deleteBrands($id)
    {
    	$data=Brands::findOrFail($id);
    	if (file_exists('upload/brand_images/'.$data->brand_image))
    	{
    	unlink('upload/brand_images/'.$data->brand_image);
        }
        $data->delete();
        $notification  = array('message' => 'Deleted Successfully','alert-type' => 'success');
         return redirect()->route('all.brands')->with($notification);
    }//End Method
    		
}
