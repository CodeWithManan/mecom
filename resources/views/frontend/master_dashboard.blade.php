<!DOCTYPE html>
<html class="no-js" lang="en">
@php
   $seo =  App\Models\Seo::find(1);
@endphp
<head>
    <meta charset="utf-8" />
    <title>@yield('title')</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="title" content="{{ $seo->meta_title }}" />
    <meta name="author" content="{{ $seo->meta_author }}" />
    <meta name="keywords" content="{{ $seo->meta_keyword }}" />
    <meta name="description" content="{{ $seo->meta_description }}" />
   <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="" />
    <meta property="og:type" content="" />
    <meta property="og:url" content="" />
    <meta property="og:image" content="" />
    <!-- Favicon -->  
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/assets/imgs/theme/favicon.svg') }}" />
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/main.css?v=5.3') }}" />
     <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" >
      <link href="https://cdn.jsdelivr.net/npm/rateyo@2.3.3/lib/rateyo.min.css" rel="stylesheet">


</head>

<body>
    <!-- Modal -->
 
    <!-- Quick view -->
    @include('frontend.body.quick_view')
    <!-- Header  -->
   @include('frontend.body.header')
    <!--End header-->

    <main class="main">
        @yield('main')

    </main>


  @include('frontend.body.footer')
    <!-- Preloader Start -->
   <!--  <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <img src="{{ asset('frontend/assets/imgs/theme/loading.gif') }}" alt="" />
                </div>
            </div>
        </div>
    </div> -->
    <!-- Vendor JS-->
    <script src="{{ asset('frontend/assets/js/vendor/modernizr-3.6.0.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/vendor/jquery-migrate-3.3.0.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/slick.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/jquery.syotimer.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/waypoints.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/wow.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/magnific-popup.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/select2.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/counterup.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/images-loaded.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/isotope.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/scrollup.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/jquery.vticker-min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/jquery.theia.sticky.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins/jquery.elevatezoom.js') }}"></script>
    <!-- Template  JS -->
    <script src="{{ asset('frontend/assets/js/main.js?v=5.3') }}"></script>
    <script src="{{ asset('frontend/assets/js/shop.js?v=5.3') }}"></script>
    <script src="{{ asset('frontend/assets/js/script.js') }}"></script>
   <!-- Sweet Alert -->
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  <!--  Stripe -->
  
<script>
 @if(Session::has('message'))
 var type = "{{ Session::get('alert-type','info') }}"
 switch(type){
    case 'info':
    toastr.info(" {{ Session::get('message') }} ");
    break;

    case 'success':
    toastr.success(" {{ Session::get('message') }} ");
    break;

    case 'warning':
    toastr.warning(" {{ Session::get('message') }} ");
    break;

    case 'error':
    toastr.error(" {{ Session::get('message') }} ");
    break; 
 }
 @endif 
</script>

   <script type="text/javascript">
   $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

    function viewProduct(id) {

        $.ajax({
            type: 'GET',
            url: '/product/view/model/ajax/' + id,
            dataType: 'json',
            success: function (data) {
               $('#pname').text(data.product.product_name);
               $('#pprice').text(data.product.selling_price);
               $('#pcode').text(data.product.product_code);
               $('#pcategory').text(data.product.categories.category_name);
               $('#pbrand').text(data.product.brands.brand_name);
               $('#pimage').attr('src','/upload/products/thumbnails/'+data.product.product_thumbnail);
               $('#pvendor_id').text(data.product.vendor_id);
               //Assign the id to the hiiden field for add to cart 
                $('#product_id').val(data.product.id);
                $('#qty').val();
              //Product Price
               if(data.product.discount_price == null)
               {
                 $('#pprice').text(data.product.selling_price);
                 $('#oldprice').text('');
               }else{
                 $('#pprice').text(data.product.discount_price);
                 $('#oldprice').text(data.product.selling_price);
               }//End Product Price
                
                //Start Quantity
                if(data.product.product_qty > 0)
                {
                   $('#available').text('Available');
                }else{
                    $('#stockout').text('Out Of Stock'); 
                }//End Quantity


               //Start Size 
               $('select[name="size"]').empty();
               $.each(data.size,function(key,value)
               {
                   $('select[name="size"]').append('<option value="'+value+'">'+value+'</option>');
                   if(data.size == "")
                   {
                    $('#sizeArea').hide();
                   }else{
                    $('#sizeArea').show();
                   }
               });//End Size
 
              //Start Color
                 $('select[name="color"]').empty();
               $.each(data.color,function(key,value)
               {
                   $('select[name="color"]').append('<option value="'+value+'">'+value+'</option>');
                   if(data.color == "")
                   {
                    $('#colorArea').hide();
                   }else{
                    $('#colorArea').show();
                   }
               });//End Color
            },
            error: function (xhr,status,error) {
                console.error("AJAX Request Error:", status, error);
                console.log(xhr.responseText);
            }
        });
    }
    function addToCart()
    {
        var id = $('#product_id').val();
        var qty = $('#qty').val(); 
        var product_name = $('#pname').text(); 
        var color = $('#color option:selected').text();
        var size = $('#size option:selected').text(); 
        var vendor_id = $('#pvendor_id').text();

        $.ajax(
        {
            url:'/ajax/cart/data/store/'+id,
            type:'POST',
            data:{qty:qty,product_name:product_name,color:color,size:size,vendor_id:vendor_id},
            dataType:'json',
            success:function(data)
            {
                productMiniCart();
                $('#quickViewModal').click();
                const Toast = swal.mixin({
                      toast:true,
                      position: "top-end",
                      icon: "success",
                      showConfirmButton: false,
                      timer: 3000
                });
                if($.isEmptyObject(data.error))
                {
                  Toast.fire({
                  type: "success",
                  title: data.success,
                });
                }else{
                   Toast.fire({
                  type: "error",
                  title: data.error,
                }); 
                }
                 console.log(data);
            }
        });
    }
</script>
<script type="text/javascript">
    function productMiniCart()
    {
        $.ajax({
            url:'/ajax/product/mini/cart/',
            type:'GET',
            dataType:'json',
            success:function(data)
            {
                $('#cart_items').html(data.cart_items);
                $('#sub_total').html(data.cart_total);
                var miniCart = "";
                $.each(data.carts,function(key,value)
                {
                    miniCart += `
        <ul class="list-unstyled">
            <li class="mb-0">
                <div class="d-flex align-items-center">
                    <div class="shopping-cart-img">
                        <a href="shop-product-right.html">
                            <img alt="Product" style="border-radius: 4px; padding: 10px;" src="/upload/products/thumbnails/${value.options.image}" />
                        </a>
                    </div>
                    <div class="shopping-cart-title flex-grow-1 ms-0">
                        <h4 class="mb-1">
                            <a href="shop-product-right.html" style="margin: 0; padding: 0; line-height: 20px; height: 43px; display: -webkit-box; max-width: 400px; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; color: #333; font-size: 14px; font-weight: 500;">
                                ${value.name}
                            </a>
                        </h4>
                        <h4 class="mb-0"><span>${value.qty} × </span>${value.price}</h4>
                    </div>
                    <div class="shopping-cart-delete">
                        <a  class="text-danger" type="submit" id="${value.rowId}" onclick="miniCartRemove(this.id)""><i class="fi-rs-cross-small"></i></a>
                    </div>
                </div>
            </li>
        </ul> `;
                });
                $('#miniCart').html(miniCart)
            }
        });
    }//End

    productMiniCart();
    ///Remove Items or Products From Cart
    function miniCartRemove(id)
    {
         $.ajax({
            url:'/ajax/remove/product/from/cartt/'+id,
            type:'GET',
            dataType:'json',
            success:function(data)
            {
                 productMiniCart();
                 showMyCart();
                 //Start Toaster
                const Toast = swal.mixin({
                      toast:true,
                      position: "top-end",
                      icon: "success",
                      showConfirmButton: false,
                      timer: 3000
                });
                if($.isEmptyObject(data.error))
                {
                  Toast.fire({
                  type: "success",
                  title: data.success,
                });
                }else{
                  Toast.fire({
                  type: "error",
                  title: data.error,
                }); 
                }//End Toaster   
            }//End Success
         });
    }
    function addToCartDetails()
    {
        var id = $('#dproduct_id').val();
        var qty = $('#dqty').val(); 
        var product_name = $('#dpname').text(); 
        var color = $('#dcolor option:selected').text();
        var size = $('#dsize option:selected').text(); 
        var prod_vendor_id = $('#prodvendor_id').val();
        $.ajax(
        {
            url:'/ajax/product_details/cart/data/store/'+id,
            type:'POST',
            data:{qty:qty,product_name:product_name,color:color,size:size,prod_vendor_id:prod_vendor_id},
            dataType:'json',
            success:function(data)
            {
                productMiniCart();
                const Toast = swal.mixin({
                      toast:true,
                      position: "top-end",
                      icon: "success",
                      showConfirmButton: false,
                      timer: 3000
                });
                if($.isEmptyObject(data.error))
                {
                  Toast.fire({
                  type: "success",
                  title: data.success,
                });
                }else{
                   Toast.fire({
                  type: "error",
                  title: data.error,
                }); 
                }
                
            }
        }); 
    }//
    function addToWishList(product_id)
    {
       $.ajax({
          url:'/ajax/add-to-wishlist/'+product_id,
          type:'POST',
          dataType:'json',
          success:function(data)
          {
              $('#wishQty').text(data.wishQty);
              const Toast = swal.mixin({
                      toast:true,
                      position: "top-end",
                      showConfirmButton: false,
                      timer: 3000
                });
                if($.isEmptyObject(data.error))
                {
                  Toast.fire({
                  type: "success",
                  icon: "success",
                  title: data.success,
                });
                }else{
                  Toast.fire({
                  type: "error",
                  icon: "error",
                  title: data.error,
                }); 
                }
          }
       });
    }//End
    //Start wishlist 
    function wishlist()
    {
        $.ajax({
            url:'/ajax/wishlist_data/',
            type:'GET',
            dataType:'json',
            success:function(data)
            { 
                
                wishlist_view='';
              $.each(data.product,function(key,value)
              {
                  wishlist_view += `<tr>                                
                                    <td class="image product-thumbnail"><img src="{{ asset('upload/products/thumbnails/${value.products.product_thumbnail}') }}" alt="#" /></td>
                                    <td class="product-des product-name">
                                        <h6><a class="product-name mb-10" href="shop-product-right.html">${value.products.product_name}</a></h6>
                                        <div class="product-rate-cover">
                                            <div class="product-rate d-inline-block">
                                                <div class="product-rating" style="width: 90%"></div>
                                            </div>
                                            <span class="font-small ml-5 text-muted"> (4.0)</span>
                                        </div>
                                    </td>
                                    <td class="price" data-title="Price">
                                        <h3 class="text-brand">
                                        
                                          $${value.products.discount_price !== '' ? value.products.selling_price : value.products.discount_price}
                                        </h3>
                                    </td>

                                    <td class="text-center detail-info" data-title="Stock">
                                    ${value.products.product_qty > 0
                                     ? `<span class="stock-status in-stock mb-0"> In Stock </span>`
                                     : `<span class="stock-status out-stock mb-0"> Out Of Stock </span>`
                                      }
                                        
                                    </td>
                                   
                                    <td class="action text-center" data-title="Remove">
                                        <a onclick="removeWishListItem(${value.products.id})" class="text-body"><i class="fi-rs-trash"></i></a>
                                    </td>
                                </tr>`;
              });
              $('#wish_list_data').html(wishlist_view);
            }//End Success
        });
    }//End wishlist
    wishlist();
    function removeWishListItem(id)
    {
        $.ajax({
            url:'/ajax/remove-wishlist-item/'+id,
            type:'GET',
            dataType:'json',
            success:function(data)
            { 
                wishlist();
              const Toast = swal.mixin({
                      toast:true,
                      position: "top-end",
                      showConfirmButton: false,
                      timer: 3000
                });
                if($.isEmptyObject(data.error))
                {
                  Toast.fire({
                  type: "success",
                  icon: "success",
                  title: data.success,
                });
                }else{
                  Toast.fire({
                  type: "error",
                  icon: "error",
                  title: data.error,
                }); 
                } 

            }//End Success
        });
    }//End removeWishListItem
    function addToCompare(product_id)
    {
        $.ajax({
          url:'/ajax/add-to-compare/'+product_id,
          type:'POST',
          dataType:'json',
          success:function(data)
          {
             $('#comp_count').html(data.count);
              const Toast = swal.mixin({
                      toast:true,
                      position: "top-end",
                      showConfirmButton: false,
                      timer: 3000
                });
                if($.isEmptyObject(data.error))
                {
                  Toast.fire({
                  type: "success",
                  icon: "success",
                  title: data.success,
                });
                }else{
                  Toast.fire({
                  type: "error",
                  icon: "error",
                  title: data.error,
                }); 
                }
          }
       });
    }//End Add to Compare
    function getCompareList()
    {
        $.ajax({
            url:'/ajax/show-compare-products/',
            typeL:'GET',
            dataType:'json',
            success:function(data)
            {
                var compare_list = '';
                $('#compare_list').empty();
               $.each(data,function(key,value)
               {
                  compare_list += `<tr class="pr_image">
                                    <td class="text-muted font-sm fw-600 font-heading mw-200">Preview</td>
                                    <td class="row_img"><img style="width:300px;height:300px;" src="{{ asset('upload/products/thumbnails/${value.products.product_thumbnail}') }}" /></td>
                                    
                                </tr>
                                <tr class="pr_title">
                                    <td class="text-muted font-sm fw-600 font-heading">Name</td>
                                    <td class="product_name">
                                        <h6><a href="shop-product-full.html" class="text-heading">${value.products.product_name}</a></h6>
                                    </td>
                                   
                                </tr>
                                <tr class="pr_price">
                                    <td class="text-muted font-sm fw-600 font-heading">Price</td>
                                    <td class="product_price">
                                        <h4 class="price text-brand">$${value.products.discount_price !== '' ? value.products.selling_price : value.products.discount_price}</h4>
                                    </td>
                                    
                                </tr>
                    
                                <tr class="description">
                                    <td class="text-muted font-sm fw-600 font-heading">Description</td>
                                    <td class="row_text font-xs">
                                        <p ${value.products.short_descp}</p>
                                    </td>
                                 
                                </tr>
                                <tr class="pr_stock">
                                    <td class="text-muted font-sm fw-600 font-heading">Stock Status</td>
                                   <td>${value.products.product_qty > 0
                                     ? `<span class="stock-status in-stock mb-0"> In Stock </span>`
                                     : `<span class="stock-status out-stock mb-0"> Out Of Stock </span>`
                                      }</td>
                                </tr>
                                 <tr class="pr_remove text-muted">
                                    <td class="text-muted font-md fw-600"></td>
                                    <td class="row_remove">
                                        <a onclick="removeCompareItem(${value.id})" class="text-muted"><i class="fi-rs-trash mr-5"></i><span>Remove</span> </a>
                                    </td>
                                    
                                </tr>`;
               });
               $('#compare_list').append(compare_list);
            }
        });
    }
    getCompareList();
    //Remove Comapre List 
    function removeCompareItem(compare_id)
    {
        $.ajax({
            url:'/ajax/remove-compare-item/'+compare_id,
            type:'POST',
            dataType:'json',
            success:function(data)
            {
                $('#comp_count').text(data.count);
                const Toast = swal.mixin({
                      toast:true,
                      position: "top-end",
                      showConfirmButton: false,
                      timer: 3000
                });
                if($.isEmptyObject(data.error))
                {
                  Toast.fire({
                  type: "success",
                  icon: "success",
                  title: data.success,
                });
                }else{
                  Toast.fire({
                  type: "error",
                  icon: "error",
                  title: data.error,
                }); 
                }
                getCompareList();
            }//End Success
        });
    }//End removeCompareItem
    //Show My Cart Data in the page
    function showMyCart()
    {
        $.ajax({
            url:'/ajax/show-cart-data/',
            type:'GET',
            dataType:'json',
            success:function(data)
            {
                var cart_data = '';
                 $('#cart_body').empty();
                  $.each(data.carts,function(key,value)
                  {
                     cart_data += `<tr class="pt-30">
                                   
                                    <td class="image product-thumbnail pt-40"><img src="{{ asset('upload/products/thumbnails/${value.options.image}') }}" alt="#"></td>
                                    <td class="product-des product-name">
                                        <h6 class="mb-5"><a class="product-name mb-10 text-heading" href="shop-product-right.html">${value.name}</a></h6>
                                        <div class="product-rate-cover">
                                            <div class="product-rate d-inline-block">
                                                <div class="product-rating" style="width:90%">
                                                </div>
                                            </div>
                                            <span class="font-small ml-5 text-muted"> (4.0)</span>
                                        </div>
                                    </td>
                                    <td class="price" data-title="Price">
                                        <h4 class="text-body">$${value.price}</h4>
                                    </td>
                                    <td class="price" data-title="Price">
                                        <h6 class="text-body">${value.options.color == null
                                         ? `<span>....</span>`
                                         : `<span>${value.options.color}</span>`

                                        }
                                         </h6>
                                    </td>
                                    <td class="price" data-title="Price">
                                        <h4 class="text-body">
                                        <h6 class="text-body">${value.options.size == null
                                         ? `<span>....</span>`
                                         : `<span>${value.options.size}</span>`

                                        } </h6>
                                        </h4>
                                    </td>
                                    <td class="text-center detail-info" data-title="Stock">
                                        <div class="detail-extralink mr-15">
                                            <div class="detail-qty border radius">
                                                <a id="${value.rowId}" class="qty-down" onclick="decrementQty(this.id)"><i class="fi-rs-angle-small-down"></i></a>
                                                <input type="text" name="quantity" class="qty-val" value="${value.qty}" min="1" >
                                                <a onclick="incrementQty(this.id)" id="${value.rowId}" class="qty-up"><i class="fi-rs-angle-small-up"></i></a>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="price" data-title="Price">
                                        <h4 class="text-brand">$${value.price * value.qty}</h4>
                                    </td>
                                    <td class="action text-center" data-title="Remove"><a id="${value.rowId}" onclick="removeCartData(this.id)" class="text-body"><i class="fi-rs-trash"></i></a></td>
                                </tr>`;
                  });
                  $('#cart_body').html(cart_data); 
            }//End success
        });
    }//End Show Data 
    showMyCart();
    function removeCartData(cart_item_id)
    {
        $.ajax({
            url:'/ajax/delete-mycart-item/'+cart_item_id,
            type:'GET',
            dataType:'json',
            success:function(data)
            {
                showMyCart();
                productMiniCart();
                cashCalculations(); 
                 const Toast = swal.mixin({
                      toast:true,
                      position: "top-end",
                      showConfirmButton: false,
                      timer: 3000
                });
                if($.isEmptyObject(data.error))
                {
                  Toast.fire({
                  type: "success",
                  icon: "success",
                  title: data.success,
                });
                }else{
                  Toast.fire({
                  type: "error",
                  icon: "error",
                  title: data.error,
                }); 
                }
            }//End Success

        });
    }//End
    //Decremnt Qty
    function decrementQty(rowId)
    {
        $.ajax({
            url:'/ajax/decremnet-quantity/'+rowId,
            type:'GET',
            dataType:'json',
            success:function(data)
            {
              showMyCart();
              productMiniCart();
              cashCalculations();  
            }//End Sucess
        });
    }//End Decremnt Qty
     //increment Qty
    function incrementQty(rowId)
    {
        $.ajax({
            url:'/ajax/incremnet-quantity/'+rowId,
            type:'GET',
            dataType:'json',
            success:function(data)
            {
              showMyCart();
              productMiniCart();
              cashCalculations(); 
            }//End Sucess
        });
    }//End increment Qty

</script>
<script type="text/javascript">

    function applyCoupon()
  {

    var coupon_name = $('#coupon_name').val();
    $.ajax({
      url:'/ajax/apply_coupon',
      data:{coupon_name:coupon_name},
      dataType:'json',
      type:'POST',
      success:function(data)
      {
        cashCalculations();
        if(data.coupon_validity == true)
        {
          $('#coupon_valid').hide();
        }
           const Toast = swal.mixin({
                      toast:true,
                      position: "top-end",
                      showConfirmButton: false,
                      timer: 3000
                });
                if($.isEmptyObject(data.error))
                {
                  Toast.fire({
                  type: "success",
                  icon: "success",
                  title: data.success,
                });
                }else{
                  Toast.fire({
                  type: "error",
                  icon: "error",
                  title: data.error,
                }); 
                }
      }//End Succsess
    });
  }
 function cashCalculations()
 {
    $.ajax({
      url:'/ajax/cash_calculations/',
      type:'GET',
      dataType:'json',
      success:function(data)
      {
         $('#total_cash_card').empty();
         if(data.total)
         {
            $('#total_cash_card').html(`<tr>
                                  <td class="cart_total_label">
                                            <h6 class="text-muted">Subtotal</h6>
                                        </td>
                                        <td class="cart_total_amount">
                                            <h4 class="text-brand text-end">$${data.total}</h4>
                                        </td>
                                    </tr>
                                
                             
                                    <tr>
                                        <td class="cart_total_label">
                                            <h6 class="text-muted">Grand Total</h6>
                                        </td>
                                        <td class="cart_total_amount">
                                            <h4 class="text-brand text-end">$${data.total}</h4>
                                        </td>
                                    </tr>`);
         }else{
           $('#total_cash_card').html(`<tr>
                                  <td class="cart_total_label">
                                            <h6 class="text-muted">Subtotal</h6>
                                        </td>
                                        <td class="cart_total_amount">
                                            <h4 class="text-brand text-end">$${data.sub_total}</h4>
                                        </td>
                                    </tr>

                                    <tr>
                                    <td class="cart_total_label">
                                            <h6 class="text-muted">Coupon Name</h6>
                                        </td>
                                        <td class="cart_total_amount">
                                            <h4 class="text-brand text-end">$${data.coupon_name}<a type='submit' onclick="removeCoupons()"><i class="fi-rs-trash"></i></a></h4>
                                        </td>
                                    </tr>
                                
                                 <tr>
                                    <td class="cart_total_label">
                                            <h6 class="text-muted">Coupon Discount</h6>
                                        </td>
                                        <td class="cart_total_amount">
                                            <h4 class="text-brand text-end">${data.coupon_discount}%</h4>
                                        </td>
                                    </tr>

                                    <tr>
                                    <td class="cart_total_label">
                                            <h6 class="text-muted">Discount Amount</h6>
                                        </td>
                                        <td class="cart_total_amount">
                                            <h4 class="text-brand text-end">$${data.discount_amount}</h4>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="cart_total_label">
                                            <h6 class="text-muted">Grand Total</h6>
                                        </td>
                                        <td class="cart_total_amount">
                                            <h4 class="text-brand text-end">$${data.total_amount}</h4>
                                        </td>
                                    </tr>`);
         }

      }//End Success
    });
 }//End Cash card
  cashCalculations();
  function removeCoupons()
  {
    $.ajax({
      url:'/ajax/remove_coupon/',
      type:'GET',
      dataType:'json',
      success:function(data)
      {
        cashCalculations();
         $('#coupon_valid').show();
         const Toast = swal.mixin({
                      toast:true,
                      position: "top-end",
                      showConfirmButton: false,
                      timer: 3000
                });
                if($.isEmptyObject(data.error))
                {
                  Toast.fire({
                  type: "success",
                  icon: "success",
                  title: data.success,
                });
                }else{
                  Toast.fire({
                  type: "error",
                  icon: "error",
                  title: data.error,
                }); 
                }
      }
    });
  }
</script>

</body>

</html>

 