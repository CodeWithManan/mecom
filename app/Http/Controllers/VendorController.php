<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class VendorController extends Controller
{
    public function vendorDashboard()
    {
    	return view('vendor.index');
    }//End Method
    public function vendorLogin()
    {
       return view('vendor.vendor_login');
    }//End Method
      public function vendorLogout(Request $request)
     {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('admin/login');
    }//End Method
    public function vendorProfile()
    {
    	$id = Auth::user()->id;
        $profile_data=User::find($id);
    	return view('vendor.vendor_profile_view',compact('profile_data'));
    }//End Method
   public function vendorUpdateProfile(Request $request)
   {
   	 $id = $request->id;
       $data=User::find($id);
       if($request->file('photo'))
       {
        $image = $request->file('photo');
        if(file_exists('upload/vendor_images/'.$data->photo))
        {
            @unlink(public_path('upload/vendor_images/'.$data->photo));
        }
        $image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
        $image->move(public_path('upload/vendor_images/'),$image_name);
        User::find($id)->update([
             'name'        =>   $request->name,
             'email'       =>   $request->email,
             'phone'       =>   $request->phone,
             'address'     =>   $request->address,
             'vendor_join'     =>   $request->vendor_join,
             'vendor_short_info'     =>   $request->vendor_short_info,
             'photo'       =>   $image_name,
        ]);
        $notification  = array('message' => 'Profile Updated with Image Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
       }else{
             User::find($id)->update([
             'name'        =>   $request->name,
             'email'       =>   $request->email,
             'phone'       =>   $request->phone,
             'address'     =>   $request->address,
             'vendor_join'     =>   $request->vendor_join,
             'vendor_short_info'     =>   $request->vendor_short_info,
        ]);
        $notification  = array('message' => 'Profile Updated without Image Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
       }
   }//End Method
   public function changeVendorPassword()
   {
   	return view('vendor.change_password_view');
   }//End Method 
   public function updateVendorPassword(Request $request)
   {
      
        $request->validate([
              'old_password'  => 'required',
              'new_password'  => 'required|confirmed',
              'new_password_confirmation' => 'required',
       ]);
       if(Hash::check($request->old_password,auth::user()->password))
       {
         User::whereId(auth::user()->id)->update([
             'password'        =>    Hash::make($request->new_password),       
        ]);
        return redirect()->back()->with('status','Password updated Successfully!!');  
       }else{
         return redirect()->back()->with('error','Old password does not Match!!');
       }      
   }//End Method
   public function becomeVendor()
   {
      return view('auth.become_vendor');
   }//End Method
   public function vendorRegister(Request $request)
   {
          $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed'],
        ]);

        $user = User::insert([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'vendor_join' => $request->vendor_join,
            'role'        => 'vendor',
            'status'      => 'inactive',
            'password'    => Hash::make($request->password),
        ]);

        $notification  = array('message' => 'Vendor Registered Successfully','alert-type' => 'success');
        return redirect()->route('vendor.login')->with($notification);
   }
}
