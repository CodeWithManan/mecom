<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function userDashboard()
    {
        $id = Auth::user()->id;
        $userData = User::find($id);
        return view('index',compact('userData'));
    }//End Method
    public function storeProfile(Request $request)
    {
       $id = $request->id;
       $data=User::find($id);
       if($request->file('photo'))
       {
        $image = $request->file('photo');
        @unlink(public_path('upload/user_images/'.$data->photo));
        $image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
        $image->move(public_path('upload/user_images/'),$image_name);
        User::find($id)->update([
             'name'        =>   $request->name,
             'username'        =>   $request->username,
             'email'       =>   $request->email,
             'phone'       =>   $request->phone,
             'address'     =>   $request->address,
             'photo'       =>   $image_name,
        ]);
        $notification  = array('message' => 'Profile Updated with Image Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
       }else{
             User::find($id)->update([
             'name'        =>   $request->name,
             'username'        =>   $request->username,
             'email'       =>   $request->email,
             'phone'       =>   $request->phone,
             'address'     =>   $request->address,
        ]);
        $notification  = array('message' => 'Profile Updated without Image Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
       }
    }//End Method
    public function userLogout(Request $request)
    {
    	Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $notification  = array('message' => 'Congrats, Successfully Logout !!','alert-type' => 'success');
        return redirect('/login')->with($notification);
    }//End Method
    public function updateUserPass(Request $request)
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
    }
}
