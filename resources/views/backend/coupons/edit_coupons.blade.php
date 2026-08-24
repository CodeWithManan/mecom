@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content"> 
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Manage Coupons</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Add Coupon</li>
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
										<form id="myForm" method="POST" action="{{ route('update.coupon') }}" >
											@csrf
							            <input type="hidden" name="id" value="{{ $coupon_data->id }}">
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Coupon Name</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="coupon_name" class="form-control" value="{{ $coupon_data->coupon_name }}"  />
											</div>
										</div>
											<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Coupon Discount(%)</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="coupon_discount" class="form-control" value="{{ $coupon_data->coupon_discount }}"  />
											</div>
										</div>
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Coupon Validity</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="date" name="coupon_validity" class="form-control" value="" min="{{ Carbon\Carbon::now()->format('Y-m-d') }}"  />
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
    $(document).ready(function () {
    $('#myForm').validate({
        rules: {
            coupon_name: {
                required: true,
            },
            coupon_discount: {
                required: true,
            },
            coupon_validity: {
                required: true,
            },
        },
        messages: {
            coupon_name: {
                required: 'Please Enter The Coupon Name',
            },
            coupon_discount: {
                required: 'Please Enter The Discount %',
            },
            coupon_validity: {
                required: 'Please Enter The Coupon Validity',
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