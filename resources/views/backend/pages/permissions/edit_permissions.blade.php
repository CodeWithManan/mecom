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
								<li class="breadcrumb-item active" aria-current="page">Add Permission</li>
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
										<form id="myForm" method="POST" action="{{ route('update.permission') }}" enctype='multipart/form-data'>
											@csrf
											<input type="hidden" name="id" value="{{ $permission_data->id }}">
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Permission Name</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="name" class="form-control" value="{{ $permission_data->name }}"  />
											</div>
										</div>
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Group Name</h6>
											</div>
											<div class="form-group col-sm-9  text-secondary">
												<select name="group_name" class="form-select mb-3">
								    <option>Open This Select Group</option>
								    <option value="brand" {{ $permission_data->group_name == 'brand' ? 'selected' : '' }}>Brand</option>
								    <option value="category" {{ $permission_data->group_name == 'category' ? 'selected' : '' }}>Category</option>
								    <option value="subcategory" {{ $permission_data->group_name == 'subcategory' ? 'selected' : '' }}>Subcategory</option>
								    <option value="product" {{ $permission_data->group_name == 'product' ? 'selected' : '' }}>Product</option>
								    <option value="slider" {{ $permission_data->group_name == 'slider' ? 'selected' : '' }}>Slider</option>
								    <option value="ads" {{ $permission_data->group_name == 'ads' ? 'selected' : '' }}>Ads</option>
								    <option value="coupon" {{ $permission_data->group_name == 'coupon' ? 'selected' : '' }}>Coupon</option>
								    <option value="area" {{ $permission_data->group_name == 'area' ? 'selected' : '' }}>Area</option>
								    <option value="vendor" {{ $permission_data->group_name == 'vendor' ? 'selected' : '' }}>Vendor</option>
								    <option value="order" {{ $permission_data->group_name == 'order' ? 'selected' : '' }}>Order</option>
								    <option value="return" {{ $permission_data->group_name == 'return' ? 'selected' : '' }}>Return</option>
								    <option value="report" {{ $permission_data->group_name == 'report' ? 'selected' : '' }}>Report</option>
								    <option value="use" {{ $permission_data->group_name == 'use' ? 'selected' : '' }}>User Management</option>
								    <option value="review" {{ $permission_data->group_name == 'review' ? 'selected' : '' }}>Review</option>
								    <option value="setting" {{ $permission_data->group_name == 'setting' ? 'selected' : '' }}>Setting</option>
								    <option value="blog" {{ $permission_data->group_name == 'blog' ? 'selected' : '' }}>Blog</option>
								    <option value="role" {{ $permission_data->group_name == 'role' ? 'selected' : '' }}>Role</option>
								    <option value="admin" {{ $permission_data->group_name == 'admin' ? 'selected' : '' }}>Admin</option>
								    <option value="stock" {{ $permission_data->group_name == 'stock' ? 'selected' : '' }}>Stock</option>
								</select>


											</div>
										</div>
										
										
										
										
										<div class="row">
											<div class="col-sm-3"></div>
											<div class="col-sm-9 text-secondary">
												<input type="submit" class="btn btn-primary px-4" value="Save" />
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
                name: {
                    required : true,
                }, 
                 group_name: {
                    required : true,
                }, 
            },
            messages :{
                group_name: {
                    required : 'Please Enter The Permission Name',
                },
                name: {
                    required : 'Please Enter The Group Name',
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
			 
 
@endsection