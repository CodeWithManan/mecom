<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function user()
   {
    return $this->belongsTo(User::class, 'user_id','id');
   }// End Method
   public function products()
   {
    return $this->belongsTo(Products::class, 'product_id','id');
   }// End Method
}
