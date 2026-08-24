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
							<form id="myForm" method="POST" action="{{ route('update.settings') }}" enctype='multipart/form-data'>
							    @csrf
							    <input type="hidden" name="old_image" value="{{ $data->logo }}">
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Support Phone</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <input type="text" name="support_phone" class="form-control" value="{{ $data->support_phone }}" >
							        </div>
							    </div>

							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Phone One</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <input name="phone_one"  class="form-control" value="{{ $data->phone_one }}" >
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Email</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <input type="email" name="email" class="form-control" value="{{ $data->email }}">
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Company Address</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <input type="text" name="company_address" class="form-control" value="{{ $data->company_address }}">
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Facebook</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <input type="text" name="facebook" class="form-control" value="{{ $data->facebook }}">
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Twitter</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <input type="text" name="twitter" class="form-control" value="{{ $data->twitter }}">
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Youtube</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <input type="text" name="youtube" class="form-control" value="{{ $data->youtube }}">
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Instagram</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <input type="text" name="instagram" class="form-control" value="{{ $data->instagram }}">
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Copyright</h6>
							        </div>
							        <div class="form-group col-sm-9 text-secondary">
							            <input type="text" name="copyright" class="form-control" value="{{ $data->copyright }}">
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							            <h6 class="mb-0">Logo</h6>
							        </div>
							        <div class="col-sm-9 text-secondary">
							            <input type="file" name="logo" class="form-control" value="" id="image" />
							        </div>
							    </div>
							    <div class="row mb-3">
							        <div class="col-sm-3">
							        </div>
							        <div class="col-sm-9 text-secondary">
							            <img src="{{ !empty($data->logo) ? asset($data->logo) : asset('upload/no_image.jpg') }}" alt="Admin" id="showImage" class="rounded-circle p-1 bg-primary" width="110">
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
                @if(isset($data->support_phone))
                support_phone: {
                    required: true,
                },
                @endif
                phone_one: {
                    required: true,
                }, 
                email: {
                    required: true,
                    email: true,
                }, 
                company_address: {
                    required: true,
                }, 
                facebook: {
                    required: true,
                }, 
                twitter: {
                    required: true,
                }, 
                youtube: {
                    required: true,
                }, 
                copyright: {
                    required: true,
                }, 
               
            },
            messages: {
                @if(isset($data->support_phone))
                support_phone: {
                    required: 'Please enter the support phone number.',
                },
                @endif
                phone_one: {
                    required: 'Please enter Phone One.',
                },
                email: {
                    required: 'Please enter your email address.',
                    email: 'Please enter a valid email address.',
                },
                company_address: {
                    required: 'Please enter the company address.',
                },
                facebook: {
                    required: 'Please enter the Facebook URL.',
                },
                twitter: {
                    required: 'Please enter the Twitter URL.',
                },
                youtube: {
                    required: 'Please enter the YouTube URL.',
                },
                copyright: {
                    required: 'Please enter the copyright information.',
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