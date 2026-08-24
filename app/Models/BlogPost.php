<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    use HasFactory;
    protected $guarded = [];

     public function blog_categories()
   {
    return $this->belongsTo(BlogCategory::class, 'categry_id','id');
   }//End Method
}
