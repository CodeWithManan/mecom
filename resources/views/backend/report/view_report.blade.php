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
                <form method="post" action="{{ route('search-by-date') }}">
                	@csrf
					<div class="col">
						<div class="card">
							<div class="card-body">
								<h5 class="card-title">Search By Date</h5>
								<label class="form-lable">Date:</label>
								<input type="date" name="date" class="form-control">
								<br>
								<input type="submit" class="btn btn-rounded btn-primary" value="Search">	
							</div>
						</div>
					</div>
				</form>
                <form method="post" action="{{ route('search-by-month') }}">
                	@csrf
					<div class="col">
						<div class="card">
							<div class="card-body">
								<h5 class="card-title">Search By Month</h5>
								<label class="form-label">Month:</label>
					            <select name="month_name" class="form-select ">
					            	<option selected="">Open This Select Month</option>
					                <option value="01">January</option>
			                        <option value="02">February</option>
			                        <option value="03">March</option>
			                        <option value="04">April</option>
			                        <option value="05">May</option>
			                        <option value="06">June</option>
			                        <option value="07">July</option>
			                        <option value="08">August</option>
			                        <option value="09">September</option>
			                        <option value="10">October</option>
			                        <option value="11">November</option>
			                        <option value="12">December</option>
					            </select>
					             <label class="form-label">Year:</label>
			                    <select name="year_name" class="form-select">
			                    	<option selected="">Open This Select Year</option>
			                        <option value="2024">2024</option>
			                        <option value="2023">2023</option>
			                        <option value="2022">2022</option>
			                    </select>
					             <br>
                			<input type="submit" class="btn btn-rounded btn-primary" value="Search">	
							</div>

						</div>
					</div>
				</form>
				<form action="{{ route('search-by-year') }}" method="post"> <!-- Update 'your_search_route' with the actual route -->
					@csrf
				    <div class="col">
				        <div class="card">
				            <div class="card-body">
				                <h5 class="card-title">Search By Year</h5>
				                <div class="form-group">
				                    <label class="form-label">Year:</label>
				                    <select name="year" class="form-select">
				                    	<option selected="">Open This Select Year</option>
				                        <option value="2024">2024</option>
				                        <option value="2023">2023</option>
				                        <option value="2022">2022</option>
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