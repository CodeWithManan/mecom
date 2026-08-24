@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">All Admin</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">All Admin</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">
							<a href="{{ route('add.admin') }}"  class="btn btn-primary">Add Admin</a>
							
							
						</div>
					</div>
				</div>
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase">All Admin</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Image</th>
										<th>Name</th>
										<th>Email</th>
										<th>Address</th>
										<th>Role</th>
										<th>Phone</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									@foreach($all_admin as $key => $item)
									<tr>
										<td>{{ $key + 1 }}</td>
										<td>
										    <img src="{{ !empty($item->photo) ? asset('upload/admin_images/'.$item->photo) : asset('upload/no_image.jpg') }}" 
										         width="50" 
										         height="50" 
										         class="img-thumbnail">
										</td>

										<td>{{ $item->name }}</td>
										<td>{{ $item->email }}</td>
										<td>{{ $item->address }}</td>
										<td>@foreach($item->roles as $roless)
											<span class="badge badge-pill bg-danger">{{ $roless->name }}</span>
                                            @endforeach
										</td>
										<td>{{ $item->phone }}</td>
										<td>
											<a href="{{ route('edit.admin',$item->id) }}" class="btn btn-info">Edit</a>
											<a href="{{ route('delete.admin',$item->id) }}" id="delete" class="btn btn-danger">Delete</a>
										</td>									
									</tr>
							        @endforeach
								</tbody>
								<tfoot>
									<tr>
										<th>S.No</th>
										<th>Image</th>
										<th>Name</th>
										<th>Email</th>
										<th>Address</th>
										<th>Role</th>
										<th>Phone</th>
										<th>Action</th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>

				
			</div>


@endsection