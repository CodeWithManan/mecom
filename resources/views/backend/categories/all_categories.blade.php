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
								<li class="breadcrumb-item active" aria-current="page">Data Table</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">
							<a href="{{ route('add.categories') }}"  class="btn btn-primary">Add Category</a>
							
							
						</div>
					</div>
				</div>
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase">DataTable Example</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Category Name</th>
										<th>Category Image</th>
										<th>Action</th>
										
									</tr>
								</thead>
								<tbody>
									@foreach($category_data as $key => $item)
									<tr>
										<td>{{ $key + 1 }}</td>
										<td>{{ $item->category_name }}</td>
										<td><img src="{{ asset('upload/category_images/'.$item->category_image) }}" width="50" height="50" style="object-fit: cover;" class="img-thumbnail"></td>
										<td>
											<a href="{{ route('edit.category',$item->id) }}" class="btn btn-info">Edit</a>
											<a href="{{ route('delete.category',$item->id) }}" id="delete" class="btn btn-danger">Delete</a>
										</td>									
									</tr>
							        @endforeach
								</tbody>
								<tfoot>
									<tr>
										<th>Name</th>
										<th>Position</th>
										<th>Office</th>
										<th>Age</th>	
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>

				
			</div>


@endsection