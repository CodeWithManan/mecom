@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">All Blog Category</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">All Blog Category</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">
							<a href="{{ route('add.blog.post') }}"  class="btn btn-primary">Add Post</a>
							
							
						</div>
					</div>
				</div>
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase"></h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Post Category Name</th>
										<th>Post Image</th>
										<th>Post Title</th>
										<th>Action</th>
										
									</tr>
								</thead>
								<tbody>
									@foreach($blog_categories as $key => $item)
									<tr>
										<td>{{ $key + 1 }}</td>
										<td>{{ $item->blog_categories->blog_category_name }}</td>
										<td><img style="width: 56px;
                                        height: 52px;" src="{{ asset($item->post_image) }}"></td>
										<td>{{ $item->post_title }}</td>
										<td>
											<a href="{{ route('edit.blog.post',$item->id) }}" class="btn btn-info">Edit</a>
											<a href="{{ route('delete.blog.post',$item->id) }}" id="delete" class="btn btn-danger">Delete</a>
										</td>									
									</tr>
							        @endforeach
								</tbody>
								<tfoot>
									<tr>
										<th>S.No</th>
										<th>Post Category Name</th>
										<th>Post Image</th>
										<th>Post Title</th>
										<th>Action</th>
										
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>

				
			</div>


@endsection