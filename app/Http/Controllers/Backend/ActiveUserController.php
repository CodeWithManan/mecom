<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class ActiveUserController extends Controller
{
    public function userView()
    {
       $user_data = User::where('role','user')->latest()->get();
       return view('backend.user.user_all_data',compact('user_data'));
    }//End Method allVendor
    public function allVendor()
    {
       $vendor_data = User::where('role','vendor')->latest()->get();
       return view('backend.user.vendor_all_data',compact('vendor_data'));
    }//End Method
}
