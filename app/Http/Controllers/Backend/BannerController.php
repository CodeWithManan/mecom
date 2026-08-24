<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Carbon\Carbon;
use Image;

class BannerController extends Controller
{
    public function allBanner()
    {
        $banner_data = Banner::latest()->get();
        return view('backend.banners.all_banners',compact('banner_data'));
    }//End Method
    public function addBanner()
    {
        return view('backend.banners.add_banners');
    }//End Method
    public function storeBanner(Request $request)
    {
        if($request->file('banner'))
        {
            $image = $request->file('banner');
            $image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            Image::make($image)->resize(768,450)->save('upload/banners/'.$image_name);
            Banner::insert([
                'banner_title'    =>    $request->banner_title,
                'banner_link'    =>   $request->banner_link,
                'banner'   =>    $image_name,
                'created_at'    =>    Carbon::now(), 
            ]);
        $notification  = array('message' => 'Banner Added Successfully','alert-type' => 'success');
        return redirect()->route('all.banners')->with($notification);    
        }
    }//End Method 
     public function editBanner($id)
    {
       $banner_data=Banner::find($id);
        return view('backend.banners.edit_banner',compact('banner_data'));
    }//End Method
    public function updateBanner(Request $request)
    {
        $old_image = $request->old_image;
        $id = $request->id;
        if($request->file('banner'))
        {
            $image = $request->file('banner');
            $image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            Image::make($image)->resize(768,450)->save('upload/banners/'.$image_name);
            if(file_exists('upload/banners/'.$old_image))
            {
                unlink('upload/banners/'.$old_image);
            }
            Banner::findOrFail($id)->update([
                'banner_title'    =>    $request->banner_title,
                'banner_link'    =>   $request->banner_link,
                'banner'   =>    $image_name,
                'updated_at'    =>    Carbon::now(), 
            ]);
        $notification  = array('message' => 'Updated Banner with Image Successfully','alert-type' => 'success');
        return redirect()->route('all.banners')->with($notification);    
        }else{
            Banner::find($id)->update([
               'banner_title'    =>    $request->banner_title,
                'banner_link'    =>   $request->banner_link,
                'updated_at'     =>    Carbon::now(), 
            ]);
        $notification  = array('message' => 'Updated Banner without Image Successfully','alert-type' => 'success');
         return redirect()->route('all.banners')->with($notification);
        }
    }//End Method
    public function deleteBanner($id)
    {
        $data=Banner::findOrFail($id);
        if(file_exists('upload/banners/'.$data->banner))
            {
                unlink('upload/banners/'.$data->banner);
            }
        $data->delete();
        $notification  = array('message' => 'Banner Deleted Successfully','alert-type' => 'success');
        return redirect()->route('all.banners')->with($notification);
    }//End Method
}
