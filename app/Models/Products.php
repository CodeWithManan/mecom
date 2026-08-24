<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function vendors()
   {
    return $this->belongsTo(User::class, 'vendor_id','id');
   }//End Method
   public function categories()
   {
    return $this->belongsTo(Category::class, 'category_id','id');
   }//End Method
   public function subcategory()
   {
    return $this->belongsTo(SubCategory::class, 'subcategory_id','id');
   }//End Method
   public function brands()
   {
    return $this->belongsTo(Brands::class, 'brand_id','id');
   }//End Method
}
