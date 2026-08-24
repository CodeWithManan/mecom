<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Carbon\Carbon;
use Image;


class CategoryController extends Controller
{
     public function allCategories()
    {
    	$category_data = Category::latest()->get();
        return view('backend.categories.all_categories',compact('category_data'));
    }//End Method
    public function addCategory()
    {
    	return view('backend.categories.add_categories');
    }//END mETOD
    public function storeCategory(Request $request)
    {
    	if($request->file('category_image'))
    	{
    		$image = $request->file('category_image');
    		$image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
    		Image::make($image)->resize(120,120)->save('upload/category_images/'.$image_name);
    		Category::insert([
                'category_name'    =>    $request->category_name,
                'category_slug'    =>    strtolower(str_replace(' ', '-', $request->category_name)),
                'category_image'   =>    $image_name,
                'created_at'    =>    Carbon::now(), 
    		]);
        $notification  = array('message' => 'Added Category Successfully','alert-type' => 'success');
        return redirect()->route('all.categories')->with($notification);	
    	}
    }//End Method
    public function editCategory($id)
    {
       $category_data=Category::find($id);
       return view('backend.categories.edit_category',compact('category_data'));
     }  //End Method
     public function updateCategory(Request $request)
    {
    	$old_image = $request->old_image;
    	$id = $request->id;
    	if($request->file('category_image'))
    	{
    		$image = $request->file('category_image');
    		$image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
    		Image::make($image)->resize(120,120)->save('upload/category_images/'.$image_name);
    		if(file_exists('upload/category_images/'.$old_image))
    		{
    			unlink('upload/category_images/'.$old_image);
    		}
    		Category::findOrFail($id)->update([
                'category_name'    =>    $request->category_name,
                'category_slug'    =>    strtolower(str_replace(' ', '-', $request->category_name)),
                'category_image'   =>    $image_name,
                'updated_at'       =>    Carbon::now(), 
    		]);
        $notification  = array('message' => 'Added Category with Image Successfully','alert-type' => 'success');
        return redirect()->route('all.categories')->with($notification);	
    	}else{
    		Category::find($id)->update([
                'category_name'  =>    $request->category_name,
                'category_slug'  =>    strtolower(str_replace(' ', '-', $request->category_name)),
                'updated_at'     =>    Carbon::now(), 
    		]);
        $notification  = array('message' => 'AddedCategory without Image Successfully','alert-type' => 'success');
         return redirect()->route('all.categories')->with($notification);
    	}
    }//End Method  deleteCategory
    public function deleteCategory($id)
    {
    	$data=Category::findOrFail($id);
    	if (file_exists('upload/category_images/'.$data->category_image))
    	{
    	unlink('upload/category_images/'.$data->category_image);
        }
        $data->delete();
        $notification  = array('message' => 'Deleted Successfully','alert-type' => 'success');
         return redirect()->route('all.categories')->with($notification);
    }//End Method
}
