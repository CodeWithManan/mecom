@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content"> 
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">User Profile</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Add Admin </li>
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
										<form id="myForm" method="POST" action="{{ route('store.admin.data') }}" enctype='multipart/form-data'>
											@csrf
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">User Name</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="username" class="form-control" value=""  />
											</div>
										</div>

										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Full Name</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="name" class="form-control" value=""  />
											</div>
										</div>
										
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Email</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="email" name="email" class="form-control" value=""  />
											</div>
										</div>
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Phone</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="phone" class="form-control" value=""  />
											</div>
										</div>

										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Address</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="address" class="form-control" value=""  />
											</div>
										</div>

										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Password</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="password" name="password" class="form-control" value=""  />
											</div>
										</div>

										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Assign Roles</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<select name="role_id" class="form-select">
													<option disabled="" selected="">Open To Select</option>
													@foreach($all_roles as $roles)
													<option value="{{ $roles->id }}">{{ $roles->name }}</option>
													@endforeach
												</select>
											</div>
										</div>
										
										<!-- <div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Image</h6>
											</div>
											<div class="col-sm-9 text-secondary">
												<input type="file" name="category_image" class="form-control" value="" id="image" />
											</div>
										</div> -->
										<!-- <div class="row mb-3">
											<div class="col-sm-3">
                    						</div>
											<div class="col-sm-9 text-secondary">
												<img src="{{ asset('upload/no_image.jpg') }}" alt="Admin" id="showImage" class="rounded-circle p-1 bg-primary" width="110">
											</div> -->
										<!-- 	// -->
										<!-- </div> -->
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
                username: {
                    required: true,
                },
                name: {
                    required: true,
                },
                email: {
                    required: true,
                    email: true,
                },
                phone: {
                    required: true,
                    // You can add additional rules for phone number validation if needed
                },
                address: {
                    required: true,
                },
                Password: {
                    required: true,
                    // You can add additional rules for password validation if needed
                },
                roles_id: {
                    required: true,
                },
            },
            messages: {
                username: {
                    required: 'Please enter the username.',
                },
                name: {
                    required: 'Please enter the full name.',
                },
                email: {
                    required: 'Please enter the email address.',
                    email: 'Please enter a valid email address.',
                },
                phone: {
                    required: 'Please enter the phone number.',
                },
                address: {
                    required: 'Please enter the address.',
                },
                Password: {
                    required: 'Please enter the password.',
                },
                roles_id: {
                    required: 'Please select a role.',
                },
            },
            errorElement: 'span', 
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            },
        });
    });
</script>

			 <!-- <script type="text/javascript">
			 	$(document).ready(function() {
                  $('#image').on('change', function(e) {
                  $('#showImage').attr('src', URL.createObjectURL(e.target.files[0]));
                   });
                });

			 </script> -->
 
@endsection