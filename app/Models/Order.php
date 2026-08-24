<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function division()
   {
    return $this->belongsTo(ShipDivison::class, 'division_id','id');
   }//End
    public function state()
   {
    return $this->belongsTo(ShipState::class, 'state_id','id');
   }//End
    public function district()
   {
    return $this->belongsTo(ShipDistricts::class, 'district_id','id');
   }//End
   public function user()
   {
	    return $this->belongsTo(User::class, 'user_id','id');
   }//End
   public function order_items()
{
    return $this->hasMany(OrderItems::class, 'order_id', 'id');
}
    
}
