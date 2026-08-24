<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Image;

class AdminController extends Controller
{
    public function adminDashboard()
    {
    	return view('admin.index');
    }//End Method
    public function adminLogin()
    {
    	return view('admin.admin_login');
    }//End Method
     public function logout(Request $request)
     {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('admin/login');
    }//End Method
    public function adminProfile()
    {
         $id = Auth::user()->id;
         $profile_data=User::find($id);
         return view('admin.admin_profile_view',compact('profile_data'));
    }//End Method
    public function updateProfile(Request $request)
    {
       $id = $request->id;
       $data=User::find($id);
       if($request->file('photo'))
       {
        $image = $request->file('photo');
        @unlink(public_path('upload/admin_images/'.$data->photo));
        $image_name = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
        $image->move(public_path('upload/admin_images/'),$image_name);
        User::find($id)->update([
             'name'        =>   $request->name,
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
             'email'       =>   $request->email,
             'phone'       =>   $request->phone,
             'address'     =>   $request->address,
        ]);
        $notification  = array('message' => 'Profile Updated without Image Successfully','alert-type' => 'success');
        return redirect()->back()->with($notification);
       }
    }//End Method
    public function changeAdminPassword()
    {
        return view('admin.admin_change_profile');
    }//End Method
    public function updateAdminPass(Request $request)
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
     public function allInactiveVendor()
    {
         $vendor_data = User::where('status','inactive')->where('role','vendor')->latest()->get();
         return view('backend.vendor.inactive_vendor',compact('vendor_data'));
    }//End Method
    public function allActiveVendor()
    {
         $vendor_data = User::where('status','active')->where('role','vendor')->latest()->get();
         return view('backend.vendor.active_vendor',compact('vendor_data'));
    }//End Method
    public function viewDetails($id)
    {
        $vendor_data = User::findOrFail($id);
        return view('backend.vendor.view_details',compact('vendor_data'));
    }//End Method
    public function activeToInActive(Request $request)
    {
       $id = $request->id;
       if($id)
       {
         User::where('id',$id)->where('status','active')->where('role','vendor')->update([
                 
                 'status' => 'inactive'
         ]);
        $notification  = array('message' => 'Vendor Inactive Successfully','alert-type' => 'success');
        return redirect()->route('inactive.vendor')->with($notification);
       }
    }//End Method
    public function viewDetailsInactive($id)
    {
        $vendor_data = User::findOrFail($id);
        return view('backend.vendor.inactive_view_details',compact('vendor_data'));
    }//End Method
    public function inactiveToActive(Request $request)
    {
       $id = $request->id;
       if($id)
       {
         User::where('id',$id)->where('status','inactive')->where('role','vendor')->update([
                 
                 'status' => 'active'
         ]);
        $notification  = array('message' => 'Vendor Active Successfully','alert-type' => 'success');
        return redirect()->route('active.vendor')->with($notification);
       }
    }//End Method
    public function allAdmin()
    {
        $all_admin = User::where('role','admin')->get();
        return view('backend.admin.all_admin',compact('all_admin'));
    }//End Method 
     public function addAdmin()
    {
        $all_roles = Role::get();
        return view('backend.admin.add_admin',compact('all_roles'));
    }//End Method 
        public function storeAdminData(Request $request)
        {
            $user = new User();
            $user->username = $request->username;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->password = Hash::make($request->password); 
            $user->role ='admin'; 
            $user->status ='active'; 
            $user->save();

            // Check if a role is selected
            if($request->has('role_id')) {
                // Retrieve the role by ID
                $role = Role::find($request->role_id);
                if($role) {
                    // Assign the role to the user
                    $user->assignRole($role);
                } else {
                    // Role not found
                    $notification = array('message' => 'Role not found', 'alert-type' => 'error');
                    return redirect()->back()->with($notification);
                }
            }

            $notification = array('message' => 'New User Added Successfully', 'alert-type' => 'success');
            return redirect()->route('all.admin')->with($notification);
        } //End Method
        public function editAdmin($id)
        {
           $data = User::findOrFail($id);
           $all_roles = Role::get();
           return view('backend.admin.edit_admin',compact('data','all_roles'));
        }//End Method
    public function updateAdmin(Request $request)
{
    $id = $request->id;

    $user = User::findOrFail($id);
    $user->username = $request->username;
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->address = $request->address;
    // $user->password = Hash::make($request->password); 
    $user->role = 'admin'; 
    $user->status = 'active'; 
    $user->save();
    $user->roles()->detach();
    if ($request->role_id) {
        $role = Role::find($request->role_id);
        if ($role) {
            $user->assignRole($role);
        } else {
            $notification = array('message' => 'Role does not exist', 'alert-type' => 'error');
            return redirect()->back()->with($notification);
        }
    }
    $notification = array('message' => 'User Updated Successfully', 'alert-type' => 'success');
    return redirect()->route('all.admin')->with($notification);
}//End Method
 public function deleteAdmin($id)
 {
      $user = User::findOrFail($id);
      if(!is_null($user))
      {
        $user->delete();
      }
      $notification = array('message' => 'Admin User Deleted Successfully', 'alert-type' => 'success');
    return redirect()->back()->with($notification);

 }//End Method
}
