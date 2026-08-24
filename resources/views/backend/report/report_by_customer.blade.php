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
							
							
							
						</div>
					</div>
				</div>
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase">Ecommerce Report</h6>
				<hr/>
			   <div class="row row-cols-1 row-cols-md-1 row-cols-lg-3 row-cols-xl-3">
                
                
				<form action="{{ route('search-by-customer') }}" method="post"> <!-- Update 'your_search_route' with the actual route -->
					@csrf
				    <div class="col">
				        <div class="card">
				            <div class="card-body">
				                <h5 class="card-title">Search By Customer</h5>
				                <div class="form-group">
				                    <label class="form-label">Customer:</label>
				                    <select name="customer_id" class="form-select">
				                    	<option selected="">Open This Select Customer</option>
				                    	@foreach($orders_data as $item)
				                        <option value="{{ $item->id }}">{{ $item->name }}</option>
				                       @endforeach
				                        <!-- Add more years as needed -->
				                    </select>
				                </div>
				                <br>
				                <input type="submit" class="btn btn-rounded btn-primary" value="Search">	
				            </div>
				        </div>
				    </div>
             </form>


				</div>
				
			</div>


@endsection