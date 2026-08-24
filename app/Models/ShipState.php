<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipState extends Model
{
    use HasFactory;
    protected $guarded = [];
     public function divisions()
   {
    return $this->belongsTo(ShipDivison::class, 'divison_id','id');
   }//End Method
    public function districts()
   {
    return $this->belongsTo(ShipDistricts::class, 'district_id','id');
   }//End Method
}
