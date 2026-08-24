@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content"> 
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Manage District</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Add District</li>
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
										<form id="myForm" method="POST" action="{{ route('update.state') }}" >
											@csrf
											<input type="hidden" name="id" value="{{ $state_data->id }}">
							          <div class="row mb-3">
										    <div class="col-sm-3">
										        <h6 class="mb-0">Divisons</h6>
										    </div>
										    <div class="form-group col-sm-9 text-secondary">
										        <select name="divison_id" class="form-control" id="divison_field">
										        <option value="" disabled selected>Select Division</option>
										            @foreach ($division_data as $item)
										                <option value="{{ $item->id }}" {{ $state_data->divison_id == $item->id ? 'selected' : '' }}>{{ $item->divison_name }}</option>
										            @endforeach
										        </select>
										    </div>
										</div>
										<div class="row mb-3">
										    <div class="col-sm-3">
										        <h6 class="mb-0">Districts</h6>
										    </div>
										    <div class="form-group col-sm-9 text-secondary">
										        <select name="district_id" class="form-control" id="load-district">
									            <option selected="" disabled="">Please Select District</option>
										           @foreach($district_data as $item)
										           <option value="{{ $item->id }}" {{ $state_data->district_id == $item->id ? 'selected' : '' }}>{{ $item->district_name }}</option>
										           @endforeach
										        </select>
										    </div>
										</div>
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">State</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="state_name" class="form-control" value="{{ $state_data->state_name }}"  />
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
    	$('#divison_field').on('change',function(e)
    	{
    		e.preventDefault();
    		var divison_id = $('#divison_field').val();
    		$.ajax(
    		{
                 url:'/ajax/load-district-by-division_id/'+divison_id,
                 type:'GET',
                 dataType:'json',
                 success:function(data)
                 {
                 	$('#load-district').empty();
                     $.each(data,function(key,value)
                     {
                         $('#load-district').append('<option value="'+value.id+'">'+value.district_name+'</option>')
                     });
                 }//End Success
    		});
    	})
    });
    </script>
	<script type="text/javascript">
    $(document).ready(function () {
        $('#myForm').validate({
            rules: {
                state_name: {
                    required: true,
                },
                divison_id: {
                    required: true,
                }, 
                 district_id: {
                    required: true,
                },
            },
            messages: {
                state_name: {
                    required: 'Please Enter The State Name',
                },
                divison_id: {
                    required: 'Please Select The Division Name',
                },
                 district_id: {
                    required: 'Please Select The District Name',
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