@extends('vendor.vendor_dashboard')
@section('vendor')
<style type="text/css">
	.side-gap {
      padding: 6px 8px;
    }
</style>
<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Tables</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Admin Order Details</li>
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
				<div class="row">
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header"><h4>Shipping Details</h4></div>
                                            <div class="card-body">
                                                <table class="table">
                                                    <tr>
                                                        <th>Shipping Name</th>
                                                         <th>{{ $orders->name }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Shipping Phone</th>
                                                         <th>{{ $orders->phone }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Shipping Email</th>
                                                         <th>{{ $orders->email }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Shipping Address</th>
                                                         <th>{{ $orders->address }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Division</th>
                                                         <th>{{ $orders->division->divison_name }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>District</th>
                                                         <th>{{ $orders->district->district_name }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>State</th>
                                                         <th>{{ $orders->state->state_name }}</th> 
                                                    </tr>
                                                    <tr>
                                                        <th>Post Code</th>
                                                         <th>{{ $orders->post_code }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Order Date</th>
                                                        <th>{{ $orders->order_date }}</th>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header"><h4>Order Details
                                                <span style="color: red;"> Invoice : {{ $orders->invoice_no }}</span></h4></div>
                                            <div class="card-body">
                                                <table class="table" style="background: #F4F6FA; font-weight: 600">
                                                    <tr>
                                                        <th>Name</th>
                                                         <th>{{ $orders->user->name }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Phone</th>
                                                         <th>{{ $orders->user->phone }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Payment Method</th>
                                                         <th>{{ $orders->payment_method }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Transx ID</th>
                                                         <th>{{ $orders->transaction_id }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Invoice Name</th>
                                                         <th style="color: red;">{{ $orders->invoice_no }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Order Amount</th>
                                                        <th>${{ $orders->amount }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Order Status</th>
                                                         <th><span class="badge rounded-pill bg-info">{{ $orders->status }}</span></th>
                                                    </tr>
                                                     <tr>
                                                        <th></th>
                                                         <th>
                                                        <!--  @if($orders->status == 'pending')
                                                            <a href="{{ route('pending-confirm', $orders->id) }}" id="confirmed" class="btn btn-success">Confirm Order</a>
                                                        @elseif($orders->status == 'confirmed')
                                                            <a href="{{ route('confirm-processing', $orders->id) }}" id="processing" class="btn btn-success">Processing Order</a>
                                                        @elseif($orders->status == 'processing')
                                                            <a href="{{ route('processing-delivered', $orders->id) }}" id="delivered" class="btn btn-success">Delivered Order</a>
                                                        @endif -->
                                                        </th>
                                                    </tr>
                                                   
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
				<div class="row row-cols-1 row-cols-md-1 row-cols-lg-1 row-cols-xl-1">
					<div class="col">
						<div class="card">
							<div class="table-reponsive">
                        <table class="table" style="font-weight: 600;">
                            <tbody>
                             <tr>
    <td class="col-md-1 side-gap">
        <label>Image</label>
    </td>
    <td class="col-md-2 side-gap">
        <label>Product Name</label>
    </td>
    <td class="col-md-2 side-gap">
        <label>Vendor Name</label>
    </td>
    <td class="col-md-2 side-gap">
        <label>Product Code</label>
    </td>
    <td class="col-md-1 side-gap">
        <label>Color</label>
    </td>
    <td class="col-md-1 side-gap">
        <label>Size</label>
    </td>
    <td class="col-md-1 side-gap">
        <label>Quantity</label>
    </td>
    <td class="col-md-2 side-gap">
        <label>Price</label>
    </td>
</tr>

@foreach($orderItem as $item)
<tr>
    <td class="side-gap">
        <label ><img style="height: 50px; width: 50px;" src="{{ asset('upload/products/thumbnails/'.$item->products->product_thumbnail) }}"></label>
    </td>
    <td class="side-gap">
        <label>{{ $item->products->product_name }}</label>
    </td>
    <td class="side-gap">
        @if($item->vendor_id == NULL)
            <label>Owner</label>
        @else
            <label>{{ $item->products->vendors->name }}</label>
        @endif
    </td>
    <td class="side-gap">
        <label>{{ $item->products->product_code }}</label>
    </td>
    <td class="side-gap">
        @if($item->color == NULL)
            <label>...</label>
        @else
            <label>{{ $item->color }}</label>
        @endif
    </td>
    <td class="side-gap">
        @if($item->size == NULL)
            <label>...</label>
        @else
            <label>{{ $item->size }}</label>
        @endif
    </td>
    <td class="side-gap">
        <label>{{ $item->qty }}</label>
    </td>
    <td class="side-gap">
        <label>${{ $item->price }} <br> Total = ${{ $item->qty * $item->price }}</label>
    </td>
</tr>
@endforeach
                            </tbody>
                        </table>
                    </div>
						</div>
					</div>
				
				</div>

				
			</div>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script type="text/javascript">
    $(function(){
    $(document).on('click','#confirmed',function(e){
        e.preventDefault();
        var link = $(this).attr("href");

  
                  Swal.fire({
                    title: 'Are you sure to confirm?',
                    text: "Once, you confirm you will not be able to pending again",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, Confirm it!'
                  }).then((result) => {
                    if (result.isConfirmed) {
                      window.location.href = link
                      Swal.fire(
                        'Confirm!',
                        'Confirm Change',
                        'success'
                      )
                    }
                  }) 


    });

  });

</script> 

<script type="text/javascript">
    $(function(){
    $(document).on('click','#processing',function(e){
        e.preventDefault();
        var link = $(this).attr("href");

  
                  Swal.fire({
                    title: 'Are you sure to Process?',
                    text: "Once, you Process you will not be able to Confirm again",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, Processing it!'
                  }).then((result) => {
                    if (result.isConfirmed) {
                      window.location.href = link
                      Swal.fire(
                        'Processing!',
                        'Processing Change',
                        'success'
                      )
                    }
                  }) 


    });

  });

</script>
<script type="text/javascript">
    $(function(){
    $(document).on('click','#delivered',function(e){
        e.preventDefault();
        var link = $(this).attr("href");

  
                  Swal.fire({
                    title: 'Are you sure to Delivered?',
                    text: "Once, you Delivered you will not be able to Processing again",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, Delivered it!'
                  }).then((result) => {
                    if (result.isConfirmed) {
                      window.location.href = link
                      Swal.fire(
                        'Delivered!',
                        'Delivered Change',
                        'success'
                      )
                    }
                  }) 


    });

  });

</script>
@endsection