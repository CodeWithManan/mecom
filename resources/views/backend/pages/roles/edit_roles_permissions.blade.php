@extends('admin.admin_dashboard')
@section('admin')
<style type="text/css">
	.form-check-label{
		text-transform: capitalize !important;
	}
</style>
<div class="page-content"> 
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">User Profile</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Add Brand</li>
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
										<form id="myForm" method="POST" action="{{ route('update.role.permission',$roles->id) }}">
											@csrf
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Role Name</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" name="name" value="{{ $roles->name }}">
											</div>
											<div class="form-check">
												<input class="form-check-input" type="checkbox" value="" id="permission_all">
												<label class="form-check-label" for="flexCheckDefault">Permission All</label>
											</div>
										</div>
										<hr>
									@foreach($permission_groups as $item)
								    <div class="row"> <!-- Start Row -->
								        <div class="col-md-3">
								            @php
								                $permissions = App\Models\User::getPermissionByGroupName($item->group_name);
								            @endphp
								            <div class="form-check">
										    <input class="form-check-input" type="checkbox" value="{{ $item->group_name }}" id="flexCheckDefault" {{ App\Models\User::roleHasPermission($roles, $permissions) ? 'checked' : '' }}>
										    <label class="form-check-label" for="flexCheckDefault">{{ $item->group_name }}</label>
										   </div>
  
								        </div>
								        <div class="col-md-9">
								            @foreach($permissions as $permsn)
								                <div class="form-check">
								                    <input class="form-check-input" name="permission[]" {{ $roles->hasPermissionTo($permsn->name)  ? 'checked' : '' }} type="checkbox" value="{{ $permsn->id }}" id="flexCheckDefault{{ $permsn->id }}">
								                    <label class="form-check-label" for="flexCheckDefault{{ $permsn->id }}">{{ $permsn->name }}</label>
								                </div>
								            @endforeach
								            <br>
								        </div>
								    </div><!--  End Row -->
								@endforeach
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
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

 <script type="text/javascript">
 	$('#permission_all').on('click',function()
 	{
        if($(this).is(':checked'))
        {
           $('input[type="checkbox"]').prop('checked',true);
        }else{
           $('input[type="checkbox"]').prop('checked',false);
        }
 	});
 </script>
@endsection