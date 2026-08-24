<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Models\ShipDivison;
use App\Models\ShipDistricts;
use App\Models\ShipState;
use Carbon\Carbon;

class ShippingAreaController extends Controller
{
    public function allDivisions()
    {
       $division_data = ShipDivison::latest()->get();
       return view('backend.ship.divisions.all_divisions',compact('division_data'));
    }//END Method
    public function addDivision()
    {
    	 return view('backend.ship.divisions.add_divisions');
    }//END Method
    public function storeDivisions(Request $request)
    {
        ShipDivison::insert([
           'divison_name'  =>   $request->divison_name,
           'created_at' => Carbon::now(),
       ]);
         $notification  = array('message' => 'Added Divison Successfully','alert-type' => 'success');
       return redirect()->route('all.divisions')->with($notification);
    }//END Method
     public function editDivisions($id)
    {
         $division_data = ShipDivison::findOrFail($id);
         return view('backend.ship.divisions.edit_divisions',compact('division_data'));
    }//End Method
    public function updateDivisions(Request $request)
    {
    	$id = $request->id;
        if($id)
        {
            ShipDivison::findOrFail($id)->update([
           'divison_name'  =>   $request->divison_name,
           'updated_at' => Carbon::now(),
            ]);
      $notification  = array('message' => 'Updated Divison Successfully','alert-type' => 'success');
       return redirect()->route('all.divisions')->with($notification);
        }
    }//End Method
    public function deleteDivisions($id)
    {
       ShipDivison::findOrFail($id)->delete();
       $notification  = array('message' => 'Divison Deleted Successfully','alert-type' => 'success');
       return redirect()->route('all.divisions')->with($notification);
    }//End Method
    //////////////////////////END DIVISION CRUD/////////////////////////////////
    //////////////////////////START DISTRICT CRUD///////////////////////////////
    public function allDistricts()
    {
       $district_data = ShipDistricts::latest()->get();
       return view('backend.ship.districts.all_districts',compact('district_data'));
    }//END Method 
     public function addDistrict()
    {
    	  $division_data = ShipDivison::orderBy('divison_name', 'asc')->get();
    	 return view('backend.ship.districts.add_districts',compact('division_data'));
    }//END Method 
     public function storeDistrict(Request $request)
    {
        ShipDistricts::insert([
        	'divison_id'  =>   $request->divison_id,
           'district_name'  =>   $request->district_name,
           'created_at' => Carbon::now(),
       ]);
         $notification  = array('message' => 'Added District Successfully','alert-type' => 'success');
       return redirect()->route('all.districts')->with($notification);
    }//END Method 
     public function editDistrict($id)
    {
    	$division_data = ShipDivison::orderBy('divison_name', 'asc')->get();
         $district_data = ShipDistricts::findOrFail($id);
         return view('backend.ship.districts.edit_districts',compact('district_data','division_data'));
    }//End Method
     public function updateDistrict(Request $request)
    {
    	$id = $request->id;
        if($id)
        {
            ShipDistricts::findOrFail($id)->update([
            'divison_id'  =>   $request->divison_id,	
           'district_name'  =>   $request->district_name,
           'updated_at' => Carbon::now(),
            ]);
      $notification  = array('message' => 'Updated District Successfully','alert-type' => 'success');
       return redirect()->route('all.districts')->with($notification);
        }
    }//End Method deleteDistrict
     public function deleteDistrict($id)
    {
       ShipDistricts::findOrFail($id)->delete();
       $notification  = array('message' => 'District Deleted Successfully','alert-type' => 'success');
       return redirect()->route('all.districts')->with($notification);
    }//End Method
    //////////////////////////END DISTRICT CRUD//////////////////////////////
     public function allStates()
    {
       $state_data = ShipState::latest()->get();
       return view('backend.ship.states.all_states',compact('state_data'));
    }//END Method addStates
     public function addStates()
    {
       $division_data = ShipDivison::orderBy('divison_name', 'asc')->get();
       return view('backend.ship.states.add_states',compact('division_data'));
    }//END Method
    public function loadDistricts($id)
    {
       $district_data = ShipDistricts::where('divison_id',$id)->get();
       return response()->json($district_data);
    }//End Method storeState
     public function storeState(Request $request)
    {
        ShipState::insert([
          'divison_id'  =>   $request->divison_id,
          'district_id'  =>   $request->district_id,
           'state_name'  =>   $request->state_name,
           'created_at' => Carbon::now(),
       ]);
         $notification  = array('message' => 'Added State Successfully','alert-type' => 'success');
       return redirect()->route('all.states')->with($notification);
    }//END Method  
     public function editStates($id)
    {
      $state_data = ShipState::findOrFail($id);
      $division_data = ShipDivison::orderBy('divison_name', 'asc')->get();
      $district_data = ShipDistricts::orderBy('district_name', 'asc')->get();
      return view('backend.ship.states.edit_states',compact('district_data','division_data','state_data'));
    }//End Method 
    public function updateState(Request $request)
    {
      $id = $request->id;
        if($id)
        {
            ShipState::findOrFail($id)->update([
            'divison_id'  =>   $request->divison_id,
            'district_id'  =>   $request->district_id,  
           'state_name'  =>   $request->state_name,
           'updated_at' => Carbon::now(),
            ]);
        $notification  = array('message' => 'Updated District Successfully','alert-type' => 'success');
         return redirect()->route('all.states')->with($notification);
        }
    }//End Method deleteDistrict
    public function deleteState($id)
    {
        ShipState::findOrFail($id)->delete();
       $notification  = array('message' => 'State Deleted Successfully','alert-type' => 'success');
       return redirect()->route('all.states')->with($notification);
    }//End Method

}
