<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItems extends Model
{
    use HasFactory;
    protected $guarded = [];
     public function orders()
   {
    return $this->belongsTo(Order::class, 'order_id','id');
   }//End Method
    public function products()
   {
    return $this->belongsTo(Products::class, 'product_id','id');
   }//End Method
}
