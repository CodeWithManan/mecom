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
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
								@foreach($vendor_pending_orders as $key => $item)
    @foreach($item->order_items->unique('order_id') as $order_item)
        @if($order_item->vendor_id == Auth::user()->id)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->order_date }}</td>
                <td>{{ $item->invoice_no }}</td>
                <td>${{ $item->amount }}</td>
                <td>{{ $item->payment_method }}</td>
                <td><span class="badge rounded-pill bg-success">{{ $item->status }}</td>
                <td>
                    <a href="{{ route('vendor.orders.details', $item->id) }}" class="btn btn-info" title="Details"><i class="fas fa-eye"></i></a>                
                </td>                                   
            </tr>
        @endif
    @endforeach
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