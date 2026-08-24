<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Models\Seo;
use Carbon\Carbon;
use Image;

class SiteSettingController extends Controller
{
    public function siteSetting()
	{
	    $data = SiteSetting::find(1);
	    return view('backend.setting.setting_update', compact('data'));
	}//End METHOD 
	public function updateSetting(Request $request)
{
    if ($request->hasFile('logo')) {
        $old_image = $request->old_image;
        $image = $request->file('logo');
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
        $extension = strtolower($image->getClientOriginalExtension());
        if (in_array($extension, $allowed_extensions)) {
            $image_name = hexdec(uniqid()) . '.' . $extension;
            Image::make($image)->resize(180, 56)->save(public_path('upload/site_settings_logo/') . $image_name);
            $save_url = 'upload/site_settings_logo/' . $image_name;
            if (file_exists($old_image)) {
                unlink($old_image);
            }
            SiteSetting::find(1)->update([
                'support_phone' => $request->support_phone,
                'phone_one' => $request->phone_one,
                'email' => $request->email,
                'company_address' => $request->company_address,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'youtube' => $request->youtube,
                'instagram' => $request->instagram,
                'copyright' => $request->copyright,
                'logo' => $save_url,
                'updated_at' => Carbon::now(),
            ]);
            $notification = array('message' => 'Site Setting Updated Successfully', 'alert-type' => 'success');
            return redirect()->back()->with($notification);
        } else {
            $notification = array('message' => 'Invalid image format. Please upload a JPEG, JPG, PNG, or WebP image.', 'alert-type' => 'error');
            return redirect()->back()->with($notification);
        }
    } else {
        SiteSetting::find(1)->update([
            'support_phone' => $request->support_phone,
            'phone_one' => $request->phone_one,
            'email' => $request->email,
            'company_address' => $request->company_address,
            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'youtube' => $request->youtube,
            'instagram' => $request->instagram,
            'copyright' => $request->copyright,
            'updated_at' => Carbon::now(),
        ]);
        $notification = array('message' => 'Site Setting Updated Without Image Successfully', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
    }
   }//Menthod
   public function seoSetting()
   {
       $data = Seo::find(1);
       return view('backend.seo.update_seo', compact('data'));
   } //End Method
   public function updateSeo(Request $request)
   {
   	    Seo::find(1)->update([
            'meta_title' => $request->meta_title,
            'meta_author' => $request->meta_author,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'updated_at' => Carbon::now(),
        ]);
        $notification = array('message' => 'SEO Setting Updated Successfully', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
   }

}
