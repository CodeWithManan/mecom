<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use Carbon\Carbon;
use Image;

class SliderController extends Controller
{
    public function allSliders()
    {
        $slider_data = Slider::latest()->get();
        return view('backend.sliders.all_sliders',compact('slider_data'));
    }//End Method
    public function addSliders()
    {
        return view('backend.sliders.add_slider');
    }//End Method
    public function storeSlider(Request $request)
    {
        if($request->file('slider_image'))
        {
            $image = $request->file('slider_image');
            $image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            Image::make($image)->resize(1325,467)->save('upload/slider_images/'.$image_name);
            Slider::insert([
                'slider_title'    =>    $request->slider_title,
                'short_title'    =>   $request->short_title,
                'slider_image'   =>    $image_name,
                'created_at'    =>    Carbon::now(), 
            ]);
        $notification  = array('message' => 'Slider Added Successfully','alert-type' => 'success');
        return redirect()->route('all.sliders')->with($notification);    
        }
    }//End Method
    public function editSlider($id)
    {
       $slider_data=Slider::find($id);
        return view('backend.sliders.edit_slider',compact('slider_data'));
    }//End Method
    public function updateSlider(Request $request)
    {
        $old_image = $request->old_image;
        $id = $request->id;
        if($request->file('slider_image'))
        {
            $image = $request->file('slider_image');
            $image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            Image::make($image)->resize(1325,467)->save('upload/slider_images/'.$image_name);
            if(file_exists('upload/slider_images/'.$old_image))
            {
                unlink('upload/slider_images/'.$old_image);
            }
            Slider::findOrFail($id)->update([
                'slider_title'    =>  $request->slider_title,
                'short_title'    =>   $request->short_title,
                'slider_image'   =>    $image_name,
                'updated_at'    =>    Carbon::now(), 
            ]);
        $notification  = array('message' => 'Updated Slider with Image Successfully','alert-type' => 'success');
        return redirect()->route('all.sliders')->with($notification);    
        }else{
            Slider::find($id)->update([
                 'slider_title'    =>  $request->slider_title,
                'short_title'    =>   $request->short_title,
                'updated_at'     =>    Carbon::now(), 
            ]);
        $notification  = array('message' => 'Updated Slider without Image Successfully','alert-type' => 'success');
         return redirect()->route('all.sliders')->with($notification);
        }
    }//End Method
    public function deleteSlider($id)
    {
        $data=Slider::findOrFail($id);
        if(file_exists('upload/slider_images/'.$data->slider_image))
            {
                unlink('upload/slider_images/'.$data->slider_image);
            }
        $data->delete();
        $notification  = array('message' => 'Slider Deleted Successfully','alert-type' => 'success');
         return redirect()->route('all.sliders')->with($notification);
    }//End Method
}
