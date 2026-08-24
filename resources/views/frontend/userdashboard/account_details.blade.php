@extends('dashboard')
@section('user')
@section('title')
  Account Details Page
@endsection
 <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> User Account
                </div>
            </div>
        </div>
        <div class="page-content pt-20 pb-20">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 ">
                        <div class="row">
                            <!-- Start Col md 3 Menu -->
                              @include('frontend.body.dashboard_user_menu')
                            <!-- End Col md 3 Menu -->
                            <div class="col-md-9">
                                <div class="tab-content account dashboard-content pl-50">
                                    <div class="tab-pane fade active show" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab">
                                          <div class="card">
                                            <div class="card-header">
                                                <h5>Account Details</h5>
                                            </div>
                                            <div class="card-body">
                                                <p>Already have an account? <a href="page-login.html">Log in instead!</a></p>
                                               <form method="POST" action="{{ route('store.profile') }}" enctype='multipart/form-data'>
                                                @csrf
                                                    <div class="row">
                                                        <input type="hidden" name="id" value="{{ $userData->id }}">
                                                        <div class="form-group col-md-6">
                                                            <label>Username <span class="required">*</span></label>
                                                            <input required="" value="{{ $userData->username }}" class="form-control" name="username" type="text" />
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Full Name <span class="required">*</span></label>
                                                            <input required="" value="{{ $userData->name }}" class="form-control" name="name" />
                                                        </div>
                                                        <div class="form-group col-md-12">
                                                            <label>Email <span class="required">*</span></label>
                                                            <input required="" value="{{ $userData->email }}" class="form-control" name="email" type="email" />
                                                        </div>
                                                        <div class="form-group col-md-12">
                                                            <label>Phone <span class="required">*</span></label>
                                                            <input required="" value="{{ $userData->phone }}" class="form-control" name="phone" type="text" />
                                                        </div>
                                                        <div class="form-group col-md-12">
                                                            <label>Address <span class="required">*</span></label>
                                                            <input required="" value="{{ $userData->address }}" class="form-control" name="address" type="text" />
                                                        </div>
                                                       <div class="col-md-12">
                                                          <label>Image <span class="required">*</span></label>                                                                      <input type="file" name="photo" class="form-control" value="" id="image" />
                                                       </div>
                                      
                                             
                                               <div class="col-md-12 mt-5">
                                                <img src="{{ !empty($userData->photo) ? url('upload/user_images/'.$userData->photo) : url('upload/no_image.jpg') }}" alt="Admin" id="showImage" class="rounded-circle p-1 bg-primary" width="110">
                                              </div>
                                   
                                                        <div class="col-md-12">
                                                            <button type="submit" class="btn btn-fill-out submit font-weight-bold" name="submit" value="Submit">Save Change</button>
                                                        </div>
                                                    </div>
                                                </form>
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