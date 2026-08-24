@extends('frontend.master_dashboard')
@section('main')
@section('title')
  Wishlist Page
@endsection
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Shop <span></span> Wishlist
                </div>
            </div>
        </div>
        <div class="container mb-30 mt-50">
            <div class="row">
                <div class="col-xl-10 col-lg-12 m-auto">
                    <div class="mb-50">
                        <h1 class="heading-2 mb-10">Your Wishlist</h1>
                        <h6 class="text-body">There are products in this list</h6>
                    </div>
                    <div class="table-responsive shopping-summery">
                        <table class="table table-wishlist">
                            <thead>
                                <tr class="main-heading">
                                    <th >Product</th>
                                    <th >Name</th>
                                    <th >Price</th>
                                    <th >Stock Status</th>
                                    <th  class="end" style="border-radius: 0;">Remove</th>
                                </tr>
                            </thead>
                            <tbody id="wish_list_data">
                           
                       

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    
@endsection