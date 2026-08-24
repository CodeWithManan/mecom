@extends('vendor.vendor_dashboard')
@section('vendor')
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
							
							
							
						</div>
					</div>
				</div>
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase">DataTable</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Date</th>
										<th>Invoice</th>
										<th>Amount</th>
										<th>Payment</th>
										<th>Reason</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									@foreach($vendor_return_orders as $key => $item)
									
									@if($item->orders->return_order == 1)
									<tr>
										<td>{{ $key + 1 }}</td>
										<td>{{ $item->orders->order_date }}</td>
										<td>{{ $item->orders->invoice_no }}</td>
										<td>${{ $item->orders->amount }}</td>
										<td> {{ $item->orders->payment_method }}</td>
										<td> {{ $item->orders->return_reason }}</td>
										<td>
											@if( $item->orders->return_order == 1 )
											<span class="badge rounded-pill bg-danger">Return
											</span>
											@else
											<span class="badge rounded-pill bg-danger"> Done</span>
											@endif
										</td>

										<td>
										 <a href="" class="btn btn-info" title="Details"><i class="fas fa-eye"></i></a>				
										</td>									
									</tr>
									@else
									@endif
							        @endforeach
								</tbody>
								<tfoot>
									<tr>
										<th>S.No</th>
										<th>Date</th>
										<th>Invoice</th>
										<th>Amount</th>
										<th>Payment</th>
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