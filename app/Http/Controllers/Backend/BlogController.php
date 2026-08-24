<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogCategory; 
use App\Models\BlogPost; 
use Carbon\Carbon;
use Image;

class BlogController extends Controller
{
    public function allBlogCategory()
    {
       $blog_categories =  BlogCategory::latest()->get();
       return view('backend.blog.categories.blog_categories_all',compact('blog_categories'));
    }//End Method  addBlogCategory
    public function addBlogCategory()
    {
       return view('backend.blog.categories.add_blogs_categories');
    }//End Method storeBlogCategory
    public function storeBlogCategory(Request $request)
    {
       BlogCategory::insert([
                'blog_category_name'    =>    $request->blog_category_name,
                'blog_category_slug'    =>    strtolower(str_replace(' ', '-', $request->blog_category_name)),
                'created_at'    =>    Carbon::now(), 
    		]);
        $notification  = array('message' => 'Added Blog Category Successfully','alert-type' => 'success');
        return redirect()->route('admin.blog.category')->with($notification);	
    }//End Method editBlogCategory
    public function editBlogCategory($id)
    {
        $blog_categories =  BlogCategory::where('id',$id)->first();	
       return view('backend.blog.categories.edit_blogs_categories',compact('blog_categories'));
    }//End Method updateBlogCategory
    public function updateBlogCategory(Request $request)
    {
    	$id = $request->id;
    	if($id){
    		BlogCategory::findOrFail($id)->update([
                'blog_category_name'    =>    $request->blog_category_name,
                'blog_category_slug'    =>    strtolower(str_replace(' ', '-', $request->blog_category_name)),
                'updated_at'       =>    Carbon::now(), 
    		]);
        $notification  = array('message' => 'Updated Blog Category Name Successfully','alert-type' => 'success');
        return redirect()->route('admin.blog.category')->with($notification);	
    	}
       
    }//End Method editBlogCategory 
   public function deleteBlogCategory($id)
	{
	    BlogCategory::destroy($id);

	    return redirect()->route('admin.blog.category')->with([
	        'message' => 'Deleted Successfully',
	        'alert-type' => 'success'
	    ]);
	}


	///////////////////////////////////////// Blog Post /////////////////////////////////////////
   public function adminBlogPost()
    {
       $blog_categories =  BlogPost::latest()->get();
       return view('backend.blog.post.blog_post_all',compact('blog_categories'));
    }//End Method  addBlogCategory 
    public function addBlogPost()
    {
       $blog_categories =  BlogCategory::latest()->get();
       return view('backend.blog.post.blog_post_add',compact('blog_categories'));
    }//End Method  addBlogCategory  
    public function storeBlogPost(Request $request)
    {
       if($request->hasFile('post_image'))
       {
           $image = $request->file('post_image');
           $image_name = hexdec(uniqid()). '.' . $image->getClientOriginalExtension();
           Image::make($image)->resize(1103,906)->save('upload/blog_images/'.$image_name);
           $save_url = "upload/blog_images/".$image_name;
           BlogPost::insert([
            'categry_id' => $request->categry_id,
            'post_title' => $request->post_title,
            'post_slug' => strtolower(str_replace(" ","-",$request->post_title)),
            'post_image' => $save_url,
            'post_short_description' => $request->post_short_description,
            'post_long_description' => $request->post_long_description,
            'created_at' => Carbon::now(),

          ]);
        $notification  = array('message' => 'Blog Added Successfully','alert-type' => 'success');
        return redirect()->route('admin.blog.post')->with($notification); 
       }
      
    }//End Method  editBlogPost
    public function editBlogPost($id)
      {
         $blog_post = BlogPost::where('id', $id)->first();
         $blog_categories = BlogCategory::latest()->get();
         return view('backend.blog.post.blog_post_edit', compact('blog_categories', 'blog_post'));
      } 
      public function updateBlogPost(Request $request)
      {
        $id = $request->id;
        $old_image = $request->old_image;
        if($request->hasFile('post_image'))
        {
           if(file_exists(public_path('upload/blog_images/'.$old_image)))
           {
            
             unlink('upload/blog_images/'.$old_image);
           }
           $image = $request->file('post_image');
           $image_name = hexdec(uniqid()). '.' . $image->getClientOriginalExtension();
           Image::make($image)->resize(1103,906)->save('upload/blog_images/'.$image_name);
           $save_url = "upload/blog_images/".$image_name;
           BlogPost::findOrFail($id)->update([
            'categry_id' => $request->categry_id,
            'post_title' => $request->post_title,
            'post_slug' => strtolower(str_replace(" ","-",$request->post_title)),
            'post_image' => $save_url,
            'post_short_description' => $request->post_short_description,
            'post_long_description' => $request->post_long_description,
            'updated_at' => Carbon::now(),

          ]);
        $notification  = array('message' => 'Blog Added With Image Successfully','alert-type' => 'success');
        return redirect()->route('admin.blog.post')->with($notification); 
        }else
        {
           BlogPost::findOrFail($id)->update([
            'categry_id' => $request->categry_id,
            'post_title' => $request->post_title,
            'post_slug' => strtolower(str_replace(" ","-",$request->post_title)),
            'post_short_description' => $request->post_short_description,
            'post_long_description' => $request->post_long_description,
            'updated_at' => Carbon::now(),

          ]);
        $notification  = array('message' => 'Blog Added Without Image Successfully','alert-type' => 'success');
        return redirect()->route('admin.blog.post')->with($notification);
        }
    
      }  //deleteBlogPost
   public function deleteBlogPost($id)
  {
    $data = BlogPost::where('id', $id)->first();
    
    if ($data) {
        if(file_exists('upload/blog_images/' . $data->post_image)) {
            unlink('upload/blog_images/' . $data->post_image);
        }
    } 
    $data->delete();

    $notification = array('message' => 'Blog Deleted Without Image Successfully', 'alert-type' => 'success');
    return redirect()->route('admin.blog.post')->with($notification);
    } //End Method showBlog



    ///////////////////////////////////// Blog Post Frontend /////////////////////////////////
     public function showBlog()
      {
         $blog_post = BlogPost::latest()->get();
         $blog_categories = BlogCategory::latest()->get();
         return view('frontend.blog.home_blog', compact('blog_categories', 'blog_post'));
      } //End Method
       public function showBlogDetails($id,$slug)
      {
         $blog_post = BlogPost::where('id',$id)->first();
         $blog_categories = BlogCategory::latest()->get();
         $bead_categories = BlogCategory::where('id',$blog_post->categry_id)->first();

         return view('frontend.blog.blog_details', compact('blog_categories', 'blog_post','bead_categories'));
      } //End Method 
      public function postCatWiseBlog($id,$slug)
      {
         $blog_post = BlogPost::where('categry_id',$id)->get();
         $bead_categories = BlogCategory::where('id',$id)->first();
         $blog_categories =  BlogCategory::get();
         return view('frontend.blog.category_wise_blogs', compact('blog_post','bead_categories','blog_categories'));
      } //End Methods

}
