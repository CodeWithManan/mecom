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
				<h6 class="mb-0 text-uppercase">Stock Products</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Image</th>
										<th>Product Name</th>
										<th>Price</th>
										<th>Qty</th>
										<th>Discount</th>
										<th>Status</th>
										<!-- <th>Action</th> -->
										
									</tr>
								</thead>
								<tbody>
									@foreach($product_data as $key => $item)
									<tr>
										<td>{{ $key + 1 }}</td>
										 <td><img src="{{ asset('upload/products/thumbnails/'.$item->product_thumbnail) }}" alt="{{ $item->product_name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 2px; box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);"></td>
										<td>{{ $item->product_name }}</td>
										<td>{{ $item->selling_price }}</td>
										<td>{{ $item->product_qty }}</td>
										<td><span class="badge rounded-pill bg-success ">{{ round((($item->selling_price - $item->discount_price) / $item->selling_price) * 100) }}%</span></td>
										<td>@if($item->status == 1)
                                           <span class="badge rounded-pill bg-success ">Active</span>
                                           @else
                                           <span class="badge rounded-pill bg-danger ">Inactive</span>
                                           @endif
										</td>
										
										<!-- <td style="background-color: transparent;">

									     <a href="{{ route('edit.product', $item->id) }}"  title="Edit Data" style="background-color: transparent; border-color: #6c757d; color: #000;">
									        <i class="fa fa-pencil"></i>
									    </a>

									    <a href="{{ route('delete.product', $item->id) }}" title="Delete Data" id="delete"  style="background-color: transparent; border-color: #dc3545; color: #000;">
									        <i class="fa fa-trash"></i>
									    </a>

									    <a href="{{ route('edit.category', $item->id) }}" title="Details Data" style="background-color: transparent; border-color: #007bff; color: #000;">
									        <i class="fa fa-eye"></i>
									    </a>
                                        @if($item->status == 1)
									    <a href="{{ route('active.product', $item->id) }}" title="active" style="background-color: transparent; border-color: #ffc107; color: #000;">
									        <i class="fa-solid fa-thumbs-up"></i>
									    </a>
									    @else
									    <a href="{{ route('inactive.product', $item->id) }}" title="Inactive" style="background-color: transparent; border-color: #ffc107; color: #000;">
									        <i class="fa-solid fa-thumbs-down"></i>
									    </a>
                                        @endif
									</td> -->						
									</tr>
							        @endforeach
								</tbody>
								<tfoot>
									<tr>
										<th>S.No</th>
										<th>Image</th>
										<th>Product Name</th>
										<th>Price</th>
										<th>Qty</th>
										<th>Discount</th>
										<th>Status</th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>

				
			</div>


@endsection