@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content"> 
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Blog Info</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Add Blogs</li>
							</ol>
						</nav>
					</div>
					
				</div>
				<!--end breadcrumb-->
				<div class="container">
					<div class="main-body">
						<div class="row">
							
							<div class="col-lg-8">
								<div class="card">
									<div class="card-body">
							<form id="myForm" method="POST" action="{{ route('update.blog.post') }}" enctype='multipart/form-data'>
							    @csrf
							    <input type="hidden" name="id" value="{{  $blog_post->id }}">
							    <input type="hidden" name="old_image" value="{{  $blog_post->post_image }}">
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Blog Category Name</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
									    <select name="categry_id" class="form-select" id="inputProductType">
									        <option>Select Category</option>
									        @foreach($blog_categories as $item)
									            <option value="{{ $item->id }}" {{ ( $item->id == $blog_post->categry_id) ? 'selected' : '' }}>
									                {{ $item->blog_category_name }}
									            </option>
									        @endforeach
									    </select>
								</div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Post Tile</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <input type="text" name="post_title" class="form-control" value="{{ $blog_post->post_title }}" />
							        </div>
							    </div>

							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Short Description</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <input name="post_short_description"  class="form-control" value="{{ $blog_post->post_short_description }}" >
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Long Description</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <textarea name="post_long_description" class="summernote">{{ $blog_post->post_long_description }}</textarea>
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Image</h6>
							        </div>
							        <div class="col-sm-9 text-secondary">
							            <input type="file" name="post_image" class="form-control" value="" id="image" />
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							        </div>
							        <div class="col-sm-9 text-secondary">
							            <img src="{{ !empty($blog_post->post_image) ? asset($blog_post->post_image) : asset('upload/no_image.jpg') }}" alt="Admin" id="showImage" class="rounded-circle p-1 bg-primary" width="110">
							        </div>
							    </div>
							    <div class="row">
							        <div class="col-sm-3"></div>
							        <div class="col-sm-9 text-secondary">
							            <input type="submit" class="btn btn-primary px-4" value="Save Changes" />
							        </div>
							    </div>
							</form>
									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>
			</div>
	
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                	categry_id: {
                    required : true,
                }, 
                post_title: {
                    required : true,
                }, 
                post_short_description: {
                    required : true,
                }, 
                post_long_description: {
                    required : true,
                }, 
               
            },
            messages :{
                	categry_id: {
                    required : 'Please Enter The Blog Category Name',
                },
                post_title: {
                    required : 'Please Enter The Blog Category Name',
                },
                post_short_description: {
                    required : 'Please Enter The Blog Category Name',
                },
                post_long_description: {
                    required : 'Please Enter The Blog Category Name',
                },
               
            },
            errorElement : 'span', 
            errorPlacement: function (error,element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });
    
</script>
<script type="text/javascript">
			 	$(document).ready(function() {
                  $('#image').on('change', function(e) {
                  $('#showImage').attr('src', URL.createObjectURL(e.target.files[0]));
                   });
                });

			 </script>

			 
 
@endsection