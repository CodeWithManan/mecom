@extends('dashboard')
@section('user')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> My Account
                </div>
            </div>
        </div>
        <div class="page-content pt-20 pb-20">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row">
                            <!-- Start Col md 3 Menu -->
                              @include('frontend.body.dashboard_user_menu')
                            <!-- End Col md 3 Menu -->
                            <div class="col-md-9">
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
                                                         <th><span class="badge rounded-pill bg-warning">{{ $orders->status }}</span></th>
                                                    </tr>
                                                   
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="table-reponsive">
                        <table class="table" style="font-weight: 600;">
                            <tbody>
                                <tr>
                                    <td class="col-md-1">
                                        <label>Image</label>
                                    </td>
                                    <td class="col-md-2">
                                        <label>Product Name</label>
                                    </td>
                                    <td class="col-md-2">
                                        <label>Vendor Name</label>
                                    </td>
                                    <td class="col-md-2">
                                        <label>Product Code</label>
                                    </td>
                                    <td class="col-md-1">
                                        <label>Color</label>
                                    </td>
                                    <td class="col-md-1">
                                        <label>Size </label>
                                    </td>
                                    <td class="col-md-1">
                                        <label>Quantity</label>
                                    </td>
                                    <td class="col-md-3">
                                        <label>Price</label>
                                    </td>

                                </tr>

                                @foreach($orderItem as $item)
                                <tr>
                                    <td class="col-md-1">
                                        <label><img style="height:100px;" src="{{ asset('upload/products/thumbnails/'.$item->products->product_thumbnail) }}"></label>
                                    </td>
                                    <td class="col-md-2">
                                        <label>{{ $item->products->product_name }}</label>
                                    </td>
                               
                                    @if($item->vendor_id == NULL)
                                       <td class="col-md-2">
                                        <label>Owner</label>
                                    </td>
                                    @else
                                      <td class="col-md-2">
                                        <label>{{ $item->products->vendors->name }}</label>
                                    </td>
                                    @endif
                                     <td class="col-md-2">
                                        <label>{{ $item->products->product_code }}</label>
                                    </td>
                                   @if($item->color == NULL)
                                        <td class="col-md-2">
                                            <label>...</label>
                                        </td>
                                    @else
                                        <td class="col-md-2">
                                            <label>{{ $item->color }}</label>
                                        </td>
                                    @endif

                                    @if($item->size == NULL)
                                        <td class="col-md-1">
                                            <label>...</label>
                                        </td>
                                    @else
                                        <td class="col-md-1">
                                            <label>{{ $item->size }}</label>
                                        </td>
                                    @endif
                                    <td class="col-md-1">
                                        <label>{{ $item->qty }}</label>
                                    </td>
                                    <td class="col-md-3">
                                        <label>${{ $item->price }} <br> Total = ${{ $item->qty * $item->price }}</label>
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @php
                $return_order = App\Models\Order::where('id',$orders->id)->where('return_reason','=',NULL)->first();
                @endphp
                @if($orders->status !== 'delivered')
                  
                @else
                @if($return_order)
                <form method="post" action="{{ route('return.order',$orders->id) }}">
                      <!-- return order option -->
                      @csrf
                    <div class="form-group" style=" color: #000000; font-weight: 600; font-size: initial;">
                        <label>Order Return Reason</label>
                        <textarea style="width: 40%;" name="return_reason" class="form-control"></textarea>
                    </div>
                    <button type="submit" class="btn-sm btn-danger" style="width: 40%;">Order Return
                    </button>
               </form>
               @else
               <h4 class="text-danger">You sent the return request to this Order</h4>
                 @endif
                <!--End return order option -->
                @endif
                
            </div>
        </div>

           @endsection