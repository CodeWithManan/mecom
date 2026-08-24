@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content"> 
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Banner Page</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Add Banner</li>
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
										<form id="myForm" method="POST" action="{{ route('update.banner') }}" enctype='multipart/form-data'>
											@csrf
											<input type="hidden" name="id" value="{{ $banner_data->id }}">
											<input type="hidden" name="old_image" value="{{ $banner_data->banner }}">
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Banner Title</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="banner_title" class="form-control" value="{{ $banner_data->banner_title }}"  />
											</div>
										</div>

										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Banner Link</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="banner_link" class="form-control" value="{{ $banner_data->banner_link }}"  />
											</div>
										</div>
										
										
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Image</h6>
											</div>
											<div class="col-sm-9 text-secondary">
												<input type="file" name="banner" class="form-control" value="" id="image" />
											</div>
										</div>
										<div class="row mb-3">
											<div class="col-sm-3">
                    						</div>
											<div class="col-sm-9 text-secondary">
												<img src="{{ !empty($banner_data->banner) ? asset('upload/banners/'.$banner_data->banner) : asset('upload/no_image.jpg') }}" alt="Admin" id="showImage" class="rounded-circle p-1 bg-primary" width="110">
											</div>
										<!-- 	// -->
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
 $(document).ready(function () {
    $('#myForm').validate({
        rules: {
            banner_title: {
                required: true,
            },
             banner_link: {
                required: true,
            },
            
        },
        messages: {
            banner_title: {
                required: 'Please Enter The Title of the Banner',
            },
            banner_link: {
                required: 'Please Enter The Link of the Banner',
            },
           
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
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