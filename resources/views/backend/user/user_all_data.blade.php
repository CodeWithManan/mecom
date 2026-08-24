@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Tables</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page"></li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">
							
							
							
						</div>
					</div>
				</div>
				<!--end breadcrumb-->
				<h4 class="mb-0 text-uppercase"></h4>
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
										<th>Phone</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									@foreach($user_data as $key => $item)
									<tr>
										<td>{{ $key + 1 }}</td>
										<td ><img class="rounded-circle" style="width: 50px; height: 50px;" src="{{ !empty($item->photo) ? url('upload/user_images/'. $item->photo) : url('upload/no_image.jpg') }}"></td>
										<td>{{ $item->name }}</td>
										<td>{{ $item->email }}</td>
										<td> {{ $item->phone }}</td>
										<td>
                                           @if($item->userOnline())
											<span class="badge rounded-pill bg-success">Active Now</span>
                                           @else
                                            <span class="badge rounded-pill bg-danger">{{ Carbon\Carbon::parse($item->last_seen)->diffForHumans() }}</span>
                                           @endif
										</td>
										<td>
										<a href="{{ route('admin.orders.details', $item->id) }}" class="btn btn-info" title="Details">
										  Edit
										</a>				
										<a href="{{ url('admin/download_inovice/'.$item->id) }}" class="btn btn-danger" title="Details">
										    Delete
										</a>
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
										<th>Phone</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>

				
			</div>


@endsection