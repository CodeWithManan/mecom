<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Carbon\Carbon;
use DB;
use App\Models\User;

class RolesController extends Controller
{
    public function allPermissions()
    {
       $all_permissions = Permission::orderBy('id','DESC')->get();
       return view('backend.pages.permissions.all_permissions',compact('all_permissions'));
    }//End Method
    public function addPermissions()
    {
       return view('backend.pages.permissions.add_permissions');
    }//End Method 
    public function storePermissions(Request $request)
    {
       Permission::create([
       	'name' => $request->name,
       	'group_name' => $request->group_name,
       	'created_at' => Carbon::now(),
      ]); 
       $notification  = array('message' => 'Added Permission Successfully','alert-type' => 'success');
        return redirect()->route('all.permissions')->with($notification);	
    }//End Method
    public function editPermissions($id)
    {
    	 $permission_data=Permission::find($id);
    	 return view('backend.pages.permissions.edit_permissions',compact('permission_data'));
    }//End Method
    Public function updatePermissions(Request $request)
    {
    	$id = $request->id;
       Permission::find($id)->update([
       	'name'  => $request->name,
       	'group_name' => $request->group_name,
       	'updated_at' => Carbon::now(),
       ]);
        $notification  = array('message' => 'Updated Permission Successfully','alert-type' => 'success');
        return redirect()->route('all.permissions')->with($notification);	
    }//End Method 
     public function deletePermissions($id)
    {
    	 $permission_data=Permission::find($id)->delete();
    	 $notification  = array('message' => 'Deleted Permission Successfully','alert-type' => 'success');
        return redirect()->route('all.permissions')->with($notification);
    }//End Method
    public function allRoles()
    {
     $all_roles = Role::orderBy('id', 'DESC')->get();
       return view('backend.pages.roles.all_roles',compact('all_roles'));
    }//End Method 
     public function addRoles()
    {
       return view('backend.pages.roles.add_roles');
    }//End Method  
     public function storeRoles(Request $request)
    {
       Role::create([
       	'name' => $request->name,
       	'created_at' => Carbon::now(),
      ]); 
       $notification  = array('message' => 'Added Role Successfully','alert-type' => 'success');
        return redirect()->route('all.roles')->with($notification);	
    }//End Method 
     public function editRoles($id)
    {
    	 $roles_data=Role::find($id);
    	 return view('backend.pages.roles.edit_roles',compact('roles_data'));
    }//End Method
     Public function updateRoles(Request $request)
    {
    	$id = $request->id;
        Role::find($id)->update([
       	'name'  => $request->name,
       	'updated_at' => Carbon::now(),
       ]);
        $notification  = array('message' => 'Updated Role Successfully','alert-type' => 'success');
        return redirect()->route('all.roles')->with($notification);	
    }//End Method  
     public function deleteRoles($id)
    {
    	 $permission_data=Role::find($id)->delete();
    	 $notification  = array('message' => 'Deleted Role Successfully','alert-type' => 'success');
        return redirect()->route('all.roles')->with($notification);
    }//End Method 
   public function addRolesPermission()
    {
        $roles = Role::all();
        $permissions = Permission::all();
        $permission_groups = User::getPermissionGroup();
        
        return view('backend.pages.roles.add_roles_permissions', compact('roles', 'permissions', 'permission_groups'));
    }//End Method
    public function storeRolesPermission(Request $request)
    {
        $data = array();
        $permissions = $request->permission;
        foreach($permissions as   $key => $value)
        {
            $data['role_id'] = $request->role_id;
            $data['permission_id'] = $value;
            DB::table('role_has_permissions')->insert($data);
           
        }
         $notification  = array('message' => 'Role Permission Added Successfully','alert-type' => 'success');
         return redirect()->route('all.role.permission')->with($notification); 
    }//End Method
    public function allRolesPermission()
    {
        $roles = Role::all();
        return view('backend.pages.roles.all_roles_permissions', compact('roles'));
    }//End Method
    public function adminEditRole($id)
    {
       $roles = Role::findOrFail($id);
       $permissions = Permission::all();
       $permission_groups = User::getPermissionGroup();
       return view('backend.pages.roles.edit_roles_permissions', compact('roles','permissions','permission_groups'));
    }//End Method
   public function updateRolePermissions(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::where('guard_name', 'web')
                                 ->whereIn('id', $request->permission ?? [])
                                 ->pluck('id');

        $role->syncPermissions($permissions);

        return redirect()->route('all.role.permission')->with(['message' => 'Role Permission Updated Successfully', 'alert-type' => 'success']);
    }
   public function adminDeleteRolesPermissions($id)
   {
      $role = Role::findOrFail($id);
      if(!is_null($role))
      {
        $role->delete();
      }
       $notification  = array('message' => 'Deleted Role Permission Successfully','alert-type' => 'success');
        return redirect()->route('all.role.permission')->with($notification);
   }//End Method
  
}
