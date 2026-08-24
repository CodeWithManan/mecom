<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\Category;
use Carbon\Carbon;
use Image;

class SubCategoryControlller extends Controller
{
    public function allSubCategories()
    {
        $subcategory_data = SubCategory::latest()->get();
        return view('backend.sub_categories.all_subcategories',compact('subcategory_data'));
    }//End Method
    public function addSubCategory()
    {
       $category_data = Category::orderBy('category_name','ASC')->get();
       return view('backend.sub_categories.add_subcategories',compact('category_data'));
    }//End Method
    public function storeSubCategory(Request $request)
    {
            SubCategory::insert([
                'category_id'         =>    $request->category_id,
                'subcategory_name'    =>    $request->subcategory_name,
                'subcategory_slug'    =>    strtolower(str_replace(' ', '-', $request->subcategory_name)),
                'created_at'          =>    Carbon::now(), 
            ]);
        $notification  = array('message' => 'Added SubCategory Successfully','alert-type' => 'success');
        return redirect()->route('all.subcategories')->with($notification);        
    }//End Method
    public function editSubCategory($id)
    {
       $subcategory_data=SubCategory::find($id);
       $category_data = Category::all();
       return view('backend.sub_categories.edit_subcategory',compact('subcategory_data','category_data'));
    }//End Method
    public function updateSubCategory(Request $request)
    {
        $id = $request->id;
        $subcat_name = $request->subcategory_name;
        if($subcat_name != '')
        {
           
            SubCategory::findOrFail($id)->update([
                'category_id'         =>    $request->category_id,
                'subcategory_slug'    =>    strtolower(str_replace(' ', '-',$subcat_name)),
                'subcategory_name'    =>    $subcat_name,
                'updated_at'          =>    Carbon::now(), 
            ]);
        $notification  = array('message' => 'Updated SubCategory Successfully','alert-type' => 'success');
        return redirect()->route('all.subcategories')->with($notification);    
        }
    }//End Method
    public function deleteSubCategory($id)
    {
        $data=SubCategory::findOrFail($id);
        $data->delete();
        $notification  = array('message' => 'Deleted Successfully','alert-type' => 'success');
         return redirect()->route('all.subcategories')->with($notification);
    }//End Method
    public function getSubCategory($category_id)
    {
        $data=SubCategory::where('category_id',$category_id)->get();
        return json_encode($data);
    }
}
