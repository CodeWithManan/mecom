@extends('admin.admin_dashboard')
@section('admin')
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<div class="page-content"> 
<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">eCommerce</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Add New Product</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">
							<button type="button" class="btn btn-primary">Settings</button>
							<button type="button" class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">	<span class="visually-hidden">Toggle Dropdown</span>
							</button>
							<div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">	<a class="dropdown-item" href="javascript:;">Action</a>
								<a class="dropdown-item" href="javascript:;">Another action</a>
								<a class="dropdown-item" href="javascript:;">Something else here</a>
								<div class="dropdown-divider"></div>	<a class="dropdown-item" href="javascript:;">Separated link</a>
							</div>
						</div>
					</div>
				</div>
				<!--end breadcrumb-->
  	<form id="myForm" method="POST" action="{{ route('store.product') }}" enctype='multipart/form-data'>
						  @csrf
              <div class="card">
				  <div class="card-body p-4">
					  <h5 class="card-title">Add New Product</h5>
					  <hr/>
                       <div class="form-body mt-4">
					    <div class="row">

						   <div class="col-lg-8">
                           <div class="border border-3 p-4 rounded">
                         
							<div class="mb-3 form-group">
								<label for="inputProductTitle" class="form-label">Product Name</label>
								<input type="text" name="product_name" class="form-control" id="inputProductTitle" placeholder="Enter product title">
							  </div>
							  <div class="mb-3">
										<label class="form-label">Product Tags</label>
										<input type="text" class="form-control visually-hidden" data-role="tagsinput" name="product_tags" value="new product,top product">
							   </div>
							  <div class="mb-3">
										<label class="form-label">Product Size</label>
										<input type="text" class="form-control visually-hidden" data-role="tagsinput" name="product_size" value="small, medium , large">
							</div>
							<div class="mb-3">
										<label class="form-label">Product Color</label>
										<input type="text" class="form-control visually-hidden" data-role="tagsinput" name="product_color" value="small, medium , large">
							</div>
							  <div class="mb-3 form-group">
								<label for="inputProductDescription" class="form-label">Short Description</label>
								<textarea name="short_descp" class="form-control" id="inputProductDescription" rows="3"></textarea>
							  </div>
							  <div class="mb-3 form-group">
								<label for="inputProductDescription" class="form-label">Long Description</label>
								<textarea id="mytextarea" name="long_descp">Hello, World!</textarea>
							  </div>
							  <div class="mb-3 form-group">
								<label for="inputProductDescription" class="form-label">Main Thumbnail</label>
								<input type="file" name="product_thumbnail" class="form-control" id="image">
							  </div>
							  <div ><img id="showImage" src="" style="max-width: 100px; max-height: 100px;"></div>
							 <div class="mb-3 form-group">
    <label for="inputProductDescription" class="form-label">Multiple Images</label>
    <input type="file" name="multi_img[]" class="form-control" id="multiImageInput" multiple>
</div>
						   <div id="showMultipleImages" class="row"></div>
                            </div>

						   </div>
						   <div class="col-lg-4">
							<div class="border border-3 p-4 rounded">
                              <div class="row g-3">
								<div class="col-md-6 form-group">
									<label for="inputPrice" class="form-label">Product Price</label>
									<input type="text" name="selling_price" class="form-control" id="inputPrice" placeholder="00.00">
								  </div>
								  <div class="col-md-6 " >
									<label for="inputCompareatprice" class="form-label">Discount Price</label>
									<input type="text" name="discount_price" class="form-control" id="inputCompareatprice" placeholder="00.00">
								  </div>
								  <div class="col-md-6 form-group">
									<label for="inputCostPerPrice" class="form-label">Product Code</label>
									<input type="text" name="product_code" class="form-control" id="inputCostPerPrice" placeholder="00.00">
								  </div>
								  <div class="col-md-6 form-group">
									<label for="inputStarPoints" class="form-label">Product Quantity</label>
									<input type="text" name="product_qty" class="form-control" id="inputStarPoints" placeholder="00.00">
								  </div>

								  <div class="col-12 form-group">
									<label for="inputProductType" class="form-label">Product Brand</label>
									<select name="brand_id" class="form-select" id="inputProductType">
										<option >Select Brands</option>
										@foreach($brands_data as $item)
										<option value="{{ $item->id }}">{{ $item->brand_name }}</option>
										@endforeach
									  </select>
								  </div>
								  <div class="col-12 form-group">
									<label for="inputVendor" class="form-label">Product Category</label>
									<select name="category_id" class="form-select" id="inputVendor">
										<option >Select Category</option>
										@foreach($category_data as $item)
										<option value="{{ $item->id }}">{{ $item->category_name }}</option>
										@endforeach
									 </select>
								  </div>

								  <div class="col-12 form-group">
									<label for="inputCollection" class="form-label">Product SubCategory</label>
									<select name="subcategory_id" class="form-select" id="inputCollection">
										<option></option>
										
									  </select>
								  </div>

								  <div class="col-12">
									<label for="inputCollection" class="form-label">Select Vendor</label>
									<select  name="vendor_id" class="form-select" id="inputCollection">
										<option selected="" disabled>Select Vendor</option>
										@foreach($vendor_data as $item)
										<option value="{{ $item->id }}">{{ $item->name }}</option>
										@endforeach
									  </select>
								  </div>
                                 
                                 <div class="col-12">
                                 	<div class="row g-3">
                                 		<div class="col-md-6">
                                <div class="form-check">
									<input class="form-check-input" type="checkbox" name="hot_deals" value="1" id="flexCheckDefault">
									<label class="form-check-label"  for="flexCheckDefault">Hot Deals</label>
								</div>
                                 		</div>
                                 		<div class="col-md-6">
                                 			 <div class="form-check">
									<input name="featured" class="form-check-input" type="checkbox" value="1" id="flexCheckDefault">
									<label class="form-check-label" for="flexCheckDefault">Featured</label>
								</div>
                                 		</div>
                                 	</div>
								  
							   </div>
							   <div class="col-12">
                                 	<div class="row g-3">
                                 		<div class="col-md-6">
                               <div class="form-check">
									<input class="form-check-input" name="special_offer" type="checkbox"  value="1" id="flexCheckDefault">
									<label class="form-check-label"   for="flexCheckDefault">Specail Offer</label>
								</div>
                                 		</div>
                                 		<div class="col-md-6">
                                 			 <div class="form-check">
									<input name="special_deals" class="form-check-input" type="checkbox" value="1" id="flexCheckDefault">
									<label class="form-check-label" for="flexCheckDefault">Specail Deals</label>
								</div>
                                 		</div>
                                 	</div>
								  
							   </div>

								  <hr>
								  <div class="col-12">
									  <div class="d-grid">
                                         <button type="submit" class="btn btn-primary">Save Product</button>
									  </div>
								  </div>
							  </div> 
						  </div>
						  </div>
					   </div><!--end row-->
					   
					</div>
				  </div>
			  </div>
            </form>
			</div>
		

			</script>
			 <script type="text/javascript">
			 	$(document).ready(function() {
                  $('#image').on('change', function(e) {
                  $('#showImage').attr('src', URL.createObjectURL(e.target.files[0]));
                   });
                });

			 </script>
			<script type="text/javascript">
// 	$(document).ready(function() {
//     $('#multiImageInput').on('change', function(e) {
//         if (window.File && window.FileReader && window.FileList && window.Blob) {
//             $('#showMultipleImages').empty();
//             const files = e.target.files;
//             const output = $('#showMultipleImages');
            
//             for (let i = 0; i < files.length; i++) {
//                 if (!files[i].type.match("image")) continue;

//                 const picReader = new FileReader();

//                 picReader.addEventListener('load', function(e) {
//                     const picFile = e.target;
//                     console.log(picFile.result);
                    
//                     // Create an image element with width and height set to 100px
//                     const img = $('<img>', { 
//                         src: picFile.result,
//                         width: 100,
//                         height: 100
//                     });

//                     const div = $('<div>').append(img);
//                     output.append(div);
//                 });

//                 // Read the image file as a data URL
//                 picReader.readAsDataURL(files[i]);
//             }
//         } else {
//             alert('Your Browser does not support the File API');
//         }
//     });
// });


          $(document).ready(function() {
        $('#multiImageInput').on('change', function(e) {
            $('#showMultipleImages').empty();

            if (e.target.files && e.target.files.length > 0) {
				 e.target.files.forEach(function(file, index) {
					    var img = $('<img>')
					        .attr('src', URL.createObjectURL(file))
					        .addClass('img-thumbnail mx-2')
					        .css({'width': '100px', 'height': '100px'});

					    $('#showMultipleImages').append(img);
					});
            }
        });
    });
</script>
<script type="text/javascript">
	 $(document).ready(function()
	 {
	 	$('select[name="category_id"]').on('change',function()
	 	{
               var category_id = $(this).val();
               if(category_id)
               {
                   $.ajax({
                   	   url:'{{ url("/subcategory/ajax")}}/'+category_id,
                   	   type:'GET',
                   	   dataType:'json',
                   	   success:function(data)
                   	   {
                         $('select[name="subcategory_id"]').html('');
                         $.each(data,function(index,value)
                         {
                               $('select[name="subcategory_id"]').append('<option value="'+value.id+'">'+value.subcategory_name+'</option>');
                         }); 
                   	   },
                   });
               }else{
               	alert('please select the category');
               }
	 	});
	 });
</script>
<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
          rules: {
    product_name: {
        required: true,
    },
    product_code: {
        required: true,
    },
    product_qty: {
        required: true,
    },
    brand_id: {
        required: true,
    },
    category_id: {
        required: true,
    },
    subcategory_id: {
        required: true,
    },
    short_descp: {
        required: true,
    },
    product_thumbnail: {
        required: true,
    },
    multi_img: {
        required: true,
    },
    selling_price: {
        required: true,
    },
},
messages: {
    product_name: {
        required: 'Please Enter The Product Name',
    },
    product_code: {
        required: 'Please Enter The Product Code',
    },
    product_qty: {
        required: 'Please Enter The Product Quantity',
    },
    brand_id: {
        required: 'Please Enter The Brand ID',
    },
    category_id: {
        required: 'Please Enter The Category ',
    },
    subcategory_id: {
        required: 'Please Enter The Subcategory',
    },
    short_descp: {
        required: 'Please Enter The Short Description',
    },
    product_thumbnail: {
        required: 'Please Enter The Product Thumbnail',
    },
    multi_img: {
        required: 'Please Enter The Multi Image',
    },
    selling_price: {
        required: 'Please Enter The Selling Price',
    },
},

            errorElement : 'span', 
            errorPlacement: function (error,element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });
    
</script>
@endsection