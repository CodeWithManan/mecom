<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Products;
use App\Models\Brands;
use App\Models\User;
use App\Models\MultiImag;
use Carbon\Carbon;
use Image;

class ProductController extends Controller
{
    public function allProducts()
    {
        $product_data = Products::latest()->get();
       return view('backend.products.all_products',compact('product_data'));
    }//End Method
    public function addProduct()
    {
        $category_data = Category::latest()->get();
        $brands_data = Brands::latest()->get();
        $vendor_data = User::where('role','vendor')->where('status','active')->get();
      return view('backend.products.add_product',compact('category_data','brands_data','vendor_data'));
    }//End Method
    public function storeProduct(Request $request)
    {

          $image = $request->file('product_thumbnail');
          $image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
          Image::make($image)->resize(1200,1500)->save('upload/products/thumbnails/'.$image_name);      
            $product_id = Products::insertGetId([

            'product_name' =>  $request->product_name,
            'product_slug' =>  strtolower(str_replace(' ','-',$request->product_name)),
            'product_code' =>  $request->product_code,
            'vendor_id'    =>  $request->vendor_id,

            'product_qty'   =>  $request->product_qty,
            'product_color' =>  $request->product_color,
            'product_size'  =>  $request->product_size,
            'product_tags'  =>  $request->product_tags,


            'brand_id'      => $request->brand_id,
            'category_id'   => $request->category_id,
            'subcategory_id'=> $request->subcategory_id,
            'long_descp'    => $request->long_descp,
            'short_descp'   => $request->short_descp,

            'product_thumbnail'  => $image_name,
             // Store multiple image paths as JSON
            'selling_price'      => $request->selling_price,
            'discount_price'     => $request->discount_price,


            'hot_deals'      => $request->hot_deals,
            'special_offer'  => $request->special_offer,
            'special_deals'      => $request->special_deals,
            'featured'      => $request->featured,

            'status' => 1,
            'created_at' => Carbon::now(),
            
        ]);
            // Multiple Images Upload here
           $m_images = $request->file('multi_img');
           foreach($m_images as $img)
           {
              $images = hexdec(uniqid()).'.'.$img->getClientOriginalExtension();
              Image::make($img)->resize(1500,1875)->save('upload/products/multi-image/'.$images);
              
              MultiImag::insert([

                   'product_id' => $product_id,
                   'photo_name' => $images,
                   'created_at' => Carbon::now(),

              ]);

           }//Loop Ends

        $notification  = array('message' => 'Product Added Successfully','alert-type' => 'success');
        return redirect()->route('all.products')->with($notification);

    }//End Method
    public function editProduct($pid)
    {
        $category_data = Category::latest()->get();
        $brands_data = Brands::latest()->get();
        $vendor_data = User::where('role','vendor')->where('status','active')->get();
        $product_data = Products::findOrFail($pid);
        $subcategory_data = SubCategory::latest()->get();
        $multi_images= MultiImag::where('product_id',$pid)->get();
        return view('backend.products.edit_product',compact('category_data','brands_data','vendor_data','product_data','subcategory_data','multi_images')); 
    }//End Method
    public function updateProduct(Request $request)
    {
        $pid=$request->id;
         Products::findOrFail($pid)->update([

            'product_name' =>  $request->product_name,
            'product_slug' =>  strtolower(str_replace(' ','-',$request->product_name)),
            'product_code' =>  $request->product_code,
            'vendor_id'    =>  $request->vendor_id,

            'product_qty'   =>  $request->product_qty,
            'product_color' =>  $request->product_color,
            'product_size'  =>  $request->product_size,
            'product_tags'  =>  $request->product_tags,


            'brand_id'      => $request->brand_id,
            'category_id'   => $request->category_id,
            'subcategory_id'=> $request->subcategory_id,
            'long_descp'    => $request->long_descp,
            'short_descp'   => $request->short_descp,

            'selling_price'      => $request->selling_price,
            'discount_price'     => $request->discount_price,


            'hot_deals'      => $request->hot_deals,
            'special_offer'  => $request->special_offer,
            'special_deals'  => $request->special_deals,
            'featured'      => $request->featured,

            'status' => 1,
            'updated_at' => Carbon::now(),
            
        ]);
        $notification  = array('message' => 'Product Updated without Image Successfully','alert-type' => 'success');
        return redirect()->route('all.products')->with($notification);
    }//End Method

     public function updateProductThumbnail(Request $request)
    {
        $p_id = $request->id;
        if($p_id)
        {
            $old_image = $request->old_image;
        if(file_exists('upload/products/thumbnails/'.$old_image))
        {
          unlink('upload/products/thumbnails/'.$old_image);
        }
        $image = $request->file('product_thumbnail');
        $image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
        Image::make($image)->resize(800,800)->save('upload/products/thumbnails/'.$image_name);
        Products::findOrFail($p_id)->update([
             
             'product_thumbnail'    =>    $image_name,

        ]);
        $notification  = array('message' => 'Thumbnail Updated Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
        }
       
    }//End Method
   public function updateProductMimages(Request $request)
   {
      $multi_image_id = $request->id;
      $old_photo = $request->old_photo;
      $multi_img = $request->multi_img;
      if(file_exists('upload/products/multi-image/'.$old_photo))
      {
        unlink('upload/products/multi-image/'.$old_photo);
      }
      foreach($multi_img as $key => $img)
      {
        $image_name = hexdec(uniqid()).'.'.$img->getClientOriginalExtension();
        Image::make($img)->resize(800,800)->save('upload/products/multi-image/'.$image_name);
        MultiImag::findOrFail($multi_image_id)->update([
             'photo_name'  => $image_name,
             'updated_at'  => Carbon::now(),
        ]);
      }
      $notification  = array('message' => 'Image Updated Successfully','alert-type' => 'success');
      return redirect()->back()->with($notification);

   }//End Method
  public function multiImageDelete($id)
      { 
          $data = MultiImag::findOrFail($id);

          if (file_exists('upload/products/multi-image/'.$data->photo_name)) {
              unlink('upload/products/multi-image/'.$data->photo_name);
          }
          $data->delete();
           $notification  = array('message' => 'Image Deleted Successfully','alert-type' => 'success');
      return redirect()->back()->with($notification);
      }//End Method
      public function activeProduct($id)
      {
        Products::findOrFail($id)->update([
             
             'status'  => 0,
       
        ]);
      $notification  = array('message' => 'Product is Inactive Successfully','alert-type' => 'success');
      return redirect()->back()->with($notification);

      }//End Method
      public function inactiveProduct($id)
      {
         Products::findOrFail($id)->update([             
             'status'  => 1,      
        ]);
      $notification  = array('message' => 'Product is Activated Successfully','alert-type' => 'success');
      return redirect()->back()->with($notification);
      }//End Method
      public function deleteProduct($id)
      {
        if($id)
        {
           $multi_data = MultiImag::where('product_id',$id)->get();
           foreach($multi_data as $key => $value)
           {
              if (file_exists('upload/products/multi-image/'.$value->photo_name)) 
              {
              unlink('upload/products/multi-image/'.$value->photo_name);
              }
           }
           $data =  Products::findOrFail($id);
          if (file_exists('upload/products/thumbnails/'.$data->product_thumbnail)) {
              unlink('upload/products/thumbnails/'.$data->product_thumbnail);
          }
         $data->delete();
         $notification  = array('message' => 'Product is Deleted Successfully','alert-type' => 'success');
         return redirect()->back()->with($notification);
        }
      }//End Method
      public function stockProduct()
      {
         $product_data = Products::latest()->get();
         return view('backend.products.stock_product',compact('product_data')); 
      }//End Method

}