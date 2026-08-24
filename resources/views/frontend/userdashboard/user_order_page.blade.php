@extends('dashboard')
@section('user')
<!-- Font awesome -->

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
                                <div class="tab-content account dashboard-content pl-50">
                                    <div class="tab-pane fade active show" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="mb-0">Your Orders</h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>Date</th>
                                                                <th>Total</th>
                                                                <th>Payment</th>
                                                                <th>Invoice</th>
                                                                <th>Status</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($orders  as $key =>$item)                                                  <tr>
                                                                <td>{{ $key + 1  }}</td>
                                                                <td>{{ $item->order_date }}</td>
                                                                <td>{{ $item->amount }}</td>
                                                                <td>{{ $item->payment_method }}</td>
                                                                 <td>{{ $item->invoice_no }}</td>
                                                                 <td>
                                                               
                                                                    @if($item->status == 'pending')
                                                                        <span class="badge rounded-pill bg-warning text-dark">Pending</span>
                                                                    @elseif($item->status == 'confirmed')
                                                                        <span class="badge rounded-pill bg-info text-white">Confirm</span>
                                                                    @elseif($item->status == 'processing')
                                                                        <span class="badge rounded-pill bg-primary text-white">Processing</span>
                                                                    @elseif($item->status == 'delivered')
                                                                        <span class="badge rounded-pill bg-success text-white">Delivered</span>

                                                                        @if($item->return_order == 1)
                                                                         <span class="badge rounded-pill bg-danger text-white">Return</span>
                                                                        @endif 

                                                                    @endif
                                                              
                                                                 </td>

                                                                <td>
                                                                    <a href="{{ url('user/order_details/'.$item->id) }}" class="btn-sm btn-success" id="viewInvoiceButton"><i class="fa fa-eye"></i>  View</a>
                                                                    <a href="{{ url('user/download_inovice/'.$item->id) }}" class="btn-sm btn-danger" id="viewnvoiceButton"><i class="fa fa-download"></i>    Invoice</a>
                                                                   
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
         <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
             <script type="text/javascript">
                $(document).ready(function() {
                  $('#image').on('change', function(e) {
                  $('#showImage').attr('src', URL.createObjectURL(e.target.files[0]));
                   });
                });

             </script>
        @endsection