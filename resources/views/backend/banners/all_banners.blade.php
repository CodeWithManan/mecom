@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Banners</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Banner Page</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">
							<a href="{{ route('add.banner') }}"  class="btn btn-primary">Add Banner</a>
						</div>
					</div>
				</div>
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase">All Banner : <span class="badge rounded-pill bg-danger">{{ count($banner_data) }}</span></h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Banner Title</th>
										<th>Banner link</th>
										<th>Banner</th>
										<th>Action</th>
										
									</tr>
								</thead>
								<tbody>
									@foreach($banner_data as $key => $item)
									<tr>
										<td>{{ $key + 1 }}</td>
										<td>{{ $item->banner_title }}</td>
										<td>{{ $item->banner_link }}</td>
										<td><img src="{{ asset('upload/banners/'.$item->banner) }}" width="50" height="50" style="object-fit: cover;" class="img-thumbnail"></td>
										<td>
											<a href="{{ route('edit.banner',$item->id) }}" class="btn btn-info">Edit</a>
											<a href="{{ route('delete.banner',$item->id) }}" id="delete" class="btn btn-danger">Delete</a>
										</td>									
									</tr>
							        @endforeach
								</tbody>
								<tfoot>
									<tr>
										<th>S.No</th>
										<th>Banner Title</th>
										<th>Banner link</th>
										<th>Banner</th>
										<th>Action</th>
										
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>

				
			</div>


@endsection