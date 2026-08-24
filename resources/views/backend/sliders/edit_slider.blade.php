@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content"> 
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Slider Page</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Add Slider</li>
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
										<form id="myForm" method="POST" action="{{ route('update.slider') }}" enctype='multipart/form-data'>
											@csrf
											<input type="hidden" name="id" value="{{ $slider_data->id }}">
											<input type="hidden" name="old_image" value="{{ $slider_data->slider_image }}">
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Slider Title</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="slider_title" class="form-control" value="{{ $slider_data->slider_title }}"  />
											</div>
										</div>

										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Short Title</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="short_title" class="form-control" value="{{ $slider_data->short_title }}"  />
											</div>
										</div>
										
										
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Slider Image</h6>
											</div>
											<div class="col-sm-9 text-secondary">
												<input type="file" name="slider_image" class="form-control" value="" id="image" />
											</div>
										</div>

										<div class="row mb-3">
											<div class="col-sm-3">
                    						</div>
											<div class="col-sm-9 text-secondary">
												<img src="{{ !empty($slider_data->slider_image) ? asset('upload/slider_images/'.$slider_data->slider_image) : asset('upload/no_image.jpg')}}" alt="Admin" id="showImage" class="rounded-circle p-1 bg-primary" width="110">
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
            slider_title: {
                required: true,
            },
            short_title: {
                required: true,
            },
        },
        messages: {
            slider_title: {
                required: 'Please Enter The Title of the Slider',
            },
            short_title: {
                required: 'Please Enter The Short Title of the Slider',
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