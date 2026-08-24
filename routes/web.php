<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\ReturnController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\SubCategoryControlller;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\OrderController;  
use App\Http\Controllers\Backend\VendorOrderController;
use App\Http\Controllers\Backend\ActiveUserController;
use App\Http\Controllers\Backend\SiteSettingController;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Controllers\Backend\VendorProductController;
use App\Http\Controllers\Backend\SliderController; 
use App\Http\Controllers\Backend\CouponController;
use App\Http\Controllers\Backend\ShippingAreaController;
use App\Http\Controllers\Backend\BannerController; 
use App\Http\Controllers\Backend\RolesController; 
use App\Http\Controllers\Frontend\IndexController;
use App\Http\Controllers\Frontend\CartController;  
use App\Http\Controllers\User\WishListController; 
use App\Http\Controllers\User\CompareController;
use App\Http\Controllers\User\StripeController; 
use App\Http\Controllers\User\AllUserController; 
use App\Http\Controllers\User\ReviewController;

/*

|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('frontend.index');
// });
Route::get('/', [IndexController::class, 'index']);
Route::middleware(['auth'])->group(function()
{
    Route::get('/dashboard', [UserController::class, 'userDashboard'])->name('dashboard'); 
    Route::post('/store/profile', [UserController::class, 'storeProfile'])->name('store.profile'); 
    Route::get('/user/logout', [UserController::class, 'userLogout'])->name('user.logout'); 
    Route::post('/update/user/password',[UserController::class,'updateUserPass'])->name('update.user.pass'); 


});//End Middleware group


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


 //Admin Dashboard
Route::middleware(['auth','role:admin'])->group(function(){
Route::get('/admin/dashboard',[AdminController::class,'adminDashboard'])->name('admin.dashboard'); 
Route::get('/admin/logout',[AdminController::class,'logout'])->name('admin.logout');
Route::get('/admin/profile',[AdminController::class,'adminProfile'])->name('admin.profile');
Route::post('/update/profile',[AdminController::class,'updateProfile'])->name('update.profile'); 
Route::get('/change/admin/password',[AdminController::class,'changeAdminPassword'])->name('change.admin.password');
Route::post('/update/admin/password',[AdminController::class,'updateAdminPass'])->name('update.admin.pass');

});

//Vendor Dashboard
Route::middleware(['auth','role:vendor'])->group(function(){
Route::get('/vendor/dashboard',[VendorController::class,'vendorDashboard'])->name('vendor.dashboard');
Route::get('/vendor/logout',[VendorController::class,'vendorLogout'])->name('vendor.logout');
Route::get('/vendor/profile',[VendorController::class,'vendorProfile'])->name('vendor.profile');
Route::post('/vendor/update/profile',[VendorController::class,'vendorUpdateProfile'])->name('update.vendor.profile');
Route::get('/change/vendor/password',[VendorController::class,'changeVendorPassword'])->name('change.vendor.password');
Route::post('/update/vendor/password',[VendorController::class,'updateVendorPassword'])->name('update.vendor.pass');
//All Products Routes for (Vendor)
Route::controller(VendorProductController::class)->group(function()
{



     Route::get('/all/vendor/products','allVendorProducts')->name('all.vendor.products'); 
     Route::get('/add/vendor/products','addVendorProducts')->name('add.vendor.products'); 
     Route::get('/vendor/subcategory/ajax/{id}','getVendorSubCategory'); 
     Route::post('/store/vendor/product','storeVendorProduct')->name('store.vendor.product');
     Route::get('/edit/vendor/products/{id}','editVendorProduct')->name('edit.vendor.product'); 
      Route::post('/update/vendor/product/','updateVendorProduct')->name('update.vendor.product');
      Route::post('/update/vendor/thumbnail/','updateVendorProductThumbnail')->name('update.vendor.thumbnail');
      Route::post('/update-vendor/prod-multi/images','updateVendorProductMimages')->name('update.vendor.product.multiimages');
      Route::get('/vendor-multi/img_del/{id}','vendorMultiImageDelete')->name('vendor.multi.image.del');
      Route::get('/active/vendor/product/{id}','activeVendorProduct')->name('active.vendor.product');
      Route::get('/inactive/vendor/product/{id}','inactiveVendorProduct')->name('vendor.inactive.product');
       Route::get('/delete/vendor/product/{id}','deleteVendorProduct')->name('delete.vendor.product');

});
//All Vendor Order routes
Route::controller(VendorOrderController::class)->group(function()
{
   Route::get('/vendor/pending/orders','vendorPendingOrders')->name('vendor.pending.orders');
   Route::get('/vendor/return/orders','vendorReturnOrders')->name('vendor.return.orders');
   Route::get('/vendor/complete/return/orders','vendorCompleteReturnOrders')->name('vendor.complete.return.orders');
   Route::get('/vendor/orders/detail/{order_id}','vendorOrdersDetail')->name('vendor.orders.details');
     
});
Route::controller(ReviewController::class)->group(function()
{
     Route::get('/vendor/review/pending','pendingReview')->name('vendor.pending.reviews');
     Route::get('/vendor/review/publish/{id}','vendorReviewPublish')->name('vendor.review.publish');
     Route::get('/vendor/review/published_all','reviewPublishedAll')->name('vendor.published.reviews');
     Route::get('/delete/review/by_vendor/{id}','deleteReviewByVendor')->name('delete.vendor.client_review');
});

});
Route::get('/admin/login',[AdminController::class,'adminLogin'])->middleware(RedirectIfAuthenticated::class);
Route::get('/vendor/login',[VendorController::class,'vendorLogin'])->name('vendor.login')->middleware(RedirectIfAuthenticated::class);
Route::get('/become/vendor',[VendorController::class,'becomeVendor'])->name('become.vendor');
Route::post('/vendor/register',[VendorController::class,'vendorRegister'])->name('vendor.register');

Route::middleware(['auth','role:admin'])->group(function(){
//All Brands routes
Route::controller(BrandController::class)->group(function()
{
     Route::get('/all/brands/','allBrands')->name('all.brands'); 
     Route::get('/add/brands/','addBrands')->name('add.brands'); 
     Route::post('/store/brands/','storeBrands')->name('store.brand');
     Route::get('/edit/brands/{id}','editBrands')->name('edit.brands');
     Route::post('/update/brands/','updateBrand')->name('update.brand');
     Route::get('/delete/brands/{id}','deleteBrands')->name('delete.brands');
});
Route::controller(AdminController::class)->group(function()
{
     Route::get('/all/admin/','allAdmin')->name('all.admin'); 
     Route::get('/add/admin/','addAdmin')->name('add.admin'); 
     Route::post('/store/admin/data','storeAdminData')->name('store.admin.data'); 
     Route::get('/edit/admin/{id}','editAdmin')->name('edit.admin'); 
     Route::post('/update/admin/','updateAdmin')->name('update.admin.data'); 
     Route::get('/delete/admin/{id}','deleteAdmin')->name('delete.admin'); 
});

//All Return  routes
Route::controller(ReturnController::class)->group(function()
{
     Route::get('/return/request/','returnRequest')->name('return.request'); 
     Route::get('/admin/approve/return/{id}','returnApprove')->name('admin.approve.return.order'); 
      Route::get('/return/complete/request/','returnCompleteApprove')->name('return.complete.request');
});

//All Report  routes
Route::controller(ReportController::class)->group(function()
{
     Route::get('/report/view/','reportView')->name('report.view'); 
     Route::post('/search/by/date/','searchByDate')->name('search-by-date'); 
     Route::post('/search/by/month/','searchByMonth')->name('search-by-month'); 
     Route::post('/search/by/year/','searchByYear')->name('search-by-year');
     Route::get('/report/view_by_customer/','reportViewByCustomer')->name('report.view_by_customer'); 
      Route::post('/search/by/customer/','searchByCustomer')->name('search-by-customer');
     
});
//user.view
//All Report  routes
Route::controller(ActiveUserController::class)->group(function()
{
     Route::get('/user/view/','userView')->name('report.view');  
     Route::get('/all/vendor/','allVendor')->name('all.vendor');
     
});
//All Category routes
Route::controller(CategoryController::class)->group(function()
{
     Route::get('/all/categories/','allCategories')->name('all.categories'); 
     Route::get('/add/categories/','addCategory')->name('add.categories'); 
     Route::post('/store/category/','storeCategory')->name('store.category');
     Route::get('/edit/category/{id}','editCategory')->name('edit.category');
     Route::post('/update/category/','updateCategory')->name('update.category');
     Route::get('/delete/category/{id}','deleteCategory')->name('delete.category');
});
//All SubCategory routes
Route::controller(SubCategoryControlller::class)->group(function()
{
     Route::get('/all/subcategories/','allSubCategories')->name('all.subcategories'); 
     Route::get('/add/subcategories/','addSubCategory')->name('add.subcategories'); 
     Route::post('/store/subcategory/','storeSubCategory')->name('store.subcategory');
     Route::get('/edit/subcategory/{id}','editSubCategory')->name('edit.subcategory');
     Route::post('/update/subcategory/','updateSubCategory')->name('update.subcategory');
     Route::get('/delete/subcategory/{id}','deleteSubCategory')->name('delete.subcategory');
     Route::get('/subcategory/ajax/{id}','getSubCategory');
});
//All Coupon routes
Route::controller(CouponController::class)->group(function()
{
     Route::get('/all/coupons/','allCoupons')->name('all.coupons'); 
     Route::get('/add/coupons/','addCoupons')->name('add.coupons'); 
     Route::post('/store/coupons/','storeCoupons')->name('store.coupon'); 
      Route::get('/edit/coupons/{id}','editCoupons')->name('edit.coupon'); 
      Route::post('/update/coupons/','updateCoupons')->name('update.coupon');
      Route::get('/delete/coupons/{id}','deleteCoupons')->name('delete.coupon');

});
//All Divison routes
Route::controller(ShippingAreaController::class)->group(function()
{
     Route::get('/all/divisons/','allDivisions')->name('all.divisions'); 
     Route::get('/add/division/','addDivision')->name('add.division'); 
     Route::post('/store/division/','storeDivisions')->name('store.division'); 
     Route::get('/edit/division/{id}','editDivisions')->name('edit.division'); 
     Route::post('/update/division/','updateDivisions')->name('update.division');
     Route::get('/delete/division/{id}','deleteDivisions')->name('delete.division');

});
//All District routes
Route::controller(ShippingAreaController::class)->group(function()
{
     Route::get('/all/districts/','allDistricts')->name('all.districts'); 
     Route::get('/add/district/','addDistrict')->name('add.district'); 
     Route::post('/store/district/','storeDistrict')->name('store.district'); 
     Route::get('/edit/district/{id}','editDistrict')->name('edit.district'); 
     Route::post('/update/district/','updateDistrict')->name('update.district');
     Route::get('/delete/district/{id}','deleteDistrict')->name('delete.district');

});
//All States routes
Route::controller(ShippingAreaController::class)->group(function()
{
     Route::get('/all/states/','allStates')->name('all.states'); 
     Route::get('/add/states/','addStates')->name('add.state');  
     Route::get('/ajax/load-district-by-division_id/{id}','loadDistricts');
     Route::post('/store/state/','storeState')->name('store.state'); 
     Route::get('/edit/states/{id}','editStates')->name('edit.states'); 
     Route::post('/update/state/','updateState')->name('update.state');
     Route::get('/delete/states/{id}','deleteState')->name('delete.state');

});
//All Slider Routes 
Route::controller(SliderController::class)->group(function()
{
     Route::get('/all/slider/','allSliders')->name('all.sliders'); 
     Route::get('/add/slider/','addSliders')->name('add.slider');
     Route::post('/store/slider/','storeSlider')->name('store.slider'); 
     Route::get('/edit/slider/{id}','editSlider')->name('edit.slider');
     Route::post('/update/slider/','updateSlider')->name('update.slider'); 
     Route::get('/delete/slider/{id}','deleteSlider')->name('delete.slider');
});
//All Banner Routes 
Route::controller(BannerController::class)->group(function()
{
     Route::get('/all/banners/','allBanner')->name('all.banners'); 
     Route::get('/add/banner/','addBanner')->name('add.banner');
     Route::post('/store/banner/','storeBanner')->name('store.banner'); 
     Route::get('/edit/banner/{id}','editBanner')->name('edit.banner');
     Route::post('/update/banner/','updateBanner')->name('update.banner'); 
     Route::get('/delete/banner/{id}','deleteBanner')->name('delete.banner');
});
//All Vendor Active and Inactive Routes
Route::controller(AdminController::class)->group(function()
{
     Route::get('/inactive/vendor/','allInactiveVendor')->name('inactive.vendor');
     Route::get('/active/vendor/','allActiveVendor')->name('active.vendor'); 
     Route::get('/view/details/{id}','viewDetails')->name('view.details');
     Route::post('/active/toinactive','activeToInActive')->name('inactive.details');
     Route::get('/view/detailsinactives/{id}','viewDetailsInactive')->name('view.details.inactives');
     Route::post('/do/active/vendor/','inactiveToActive')->name('do.active.vendor');
});
//All Products Routes for (Admin)
Route::controller(ProductController::class)->group(function()
{
     Route::get('/all/products/','allProducts')->name('all.products');  
     Route::get('/add/product/','addProduct')->name('add.products');
     Route::post('/store/product/','storeProduct')->name('store.product');
     Route::get('/edit/products/{id}','editProduct')->name('edit.product');
     Route::post('/update/product/','updateProduct')->name('update.product');
     Route::post('/update/thumbnail/','updateProductThumbnail')->name('update.thumbnail');
     Route::post('/update/prod-multi/images','updateProductMimages')->name('update.product.multiimages'); 
     Route::get('/multi/img_del/{id}','multiImageDelete')->name('multi.image.del');
     Route::get('/active/product/{id}','activeProduct')->name('active.product');
     Route::get('/inactive/product/{id}','inactiveProduct')->name('inactive.product');
     Route::get('/delete/product/{id}','deleteProduct')->name('delete.product');
     ////////////////////////Product Stock///////////////////////////////////
     Route::get('/stock/product/','stockProduct')->name('product.stock');

});
//Blog Categories All Routes
Route::controller(BlogController::class)->group(function()
{
     Route::get('/blog/category/','allBlogCategory')->name('admin.blog.category');
     Route::get('/add/blog/categories','addBlogCategory')->name('add.blog.categories');
     Route::post('/store/blog/categories','storeBlogCategory')->name('store.blog.category');
     Route::get('/edit/blog/category/{id}','editBlogCategory')->name('edit.blog.category');
     Route::post('/update/blog/categories','updateBlogCategory')->name('update.blog.category');
     Route::get('/delete/blog/category/{id}','deleteBlogCategory')->name('delete.blog.category');
});
//Blog Post  All Routes Admin
Route::controller(BlogController::class)->group(function()
{
     Route::get('/admin/blog/post/','adminBlogPost')->name('admin.blog.post'); 
     Route::get('/add/blog/post/','addBlogPost')->name('add.blog.post');
     Route::post('/store/blog/post/','storeBlogPost')->name('store.blog.post'); 
     Route::get('/edit/blog/post/{id}','editBlogPost')->name('edit.blog.post');  
     Route::post('/update/blog/post','updateBlogPost')->name('update.blog.post');  
     Route::get('/delete/blog/post/{id}','deleteBlogPost')->name('delete.blog.post');   
});

//All Order Controller at admin
Route::controller(OrderController::class)->group(function()
{
    Route::get('/pending/orders/','pendingOrders')->name('pending.orders');
    Route::get('/admin/orders/details/{id}','orderDetails')->name('admin.orders.details'); 
    Route::get('/admin/confirmed/orders/','adminConfirmedOrder')->name('admin.confirmed.order');
    Route::get('/admin/processing/orders/','adminProcessingOrder')->name('admin.processing.order'); 
    Route::get('/admin/delivered/orders/','adminDeliveredOrder')->name('admin.delivered.order');
    Route::get('/pending-confirm/{order_id}','pendingToConfirm')->name('pending-confirm');
    Route::get('/confirm-processing/{order_id}','confirmToProcessing')->name('confirm-processing');   
     Route::get('/processing-delivered/{order_id}','processingToDelivered')->name('processing-delivered'); 
    Route::get('/admin/download_inovice/{order_id}','downloadAdminInvoice');
 
});  
Route::controller(SiteSettingController::class)->group(function()
{
    Route::get('/site/setting/','siteSetting')->name('site.setting');
    Route::post('/update/setting/','updateSetting')->name('update.settings');
    Route::get('/seo/setting/','seoSetting')->name('seo.setting');
    Route::post('/update/seo/','updateSeo')->name('update.seo');
});
//Roles And Permissions Routes
Route::controller(RolesController::class)->group(function()
{
    Route::get('/all/permissions','allPermissions')->name('all.permissions');   
    Route::get('/add/permissions','addPermissions')->name('add.permissions');   
    Route::post('/store/permission','storePermissions')->name('store.permission');   
    Route::get('/edit/permission/{id}','editPermissions')->name('edit.permission');   
    Route::post('/update/permission/','updatePermissions')->name('update.permission');   
    Route::get('/delete/permission/{id}','deletePermissions')->name('delete.permission');  
    //////////////////////////////All Roles Routes Here//////////////////////////////////
    Route::get('/all/roles/','allRoles')->name('all.roles');  
    Route::get('/add/roles/','addRoles')->name('add.roles');  
    Route::post('/store/roles/','storeRoles')->name('store.roles');  
    Route::get('/edit/roles/{id}','editRoles')->name('edit.role');  
    Route::post('/update/roles/','updateRoles')->name('update.roles');  
    Route::get('/delete/roles/{id}','deleteRoles')->name('delete.roles');  
    ///////////////////////////Add Role Permission///////////////////////////
    Route::get('/add/roles/permission/','addRolesPermission')->name('add.role.permission');
    Route::post('/role/permission/store/','storeRolesPermission')->name('role.permission.store');
    Route::get('/all/permission/roles/','allRolesPermission')->name('all.role.permission');
    Route::get('/admin/edit/role/{id}','adminEditRole')->name('admin.edit.role');
    Route::post('/update/role/permissions/{id}','updateRolePermissions')->name('update.role.permission');
    Route::get('/admin/delete/roles/{id}','adminDeleteRolesPermissions')->name('admin.delete.roles');

    
     
});

}); //End  Admin Middleware

//IndexController Frontend All Part ...
Route::get('/product/detail/{id}/{slug}',[IndexController::class,'productDetail']);
Route::controller(BlogController::class)->group(function()
{
     Route::get('/blog','showBlog')->name('frontend.blog'); //blog.details   
     Route::get('blog/details/{id}/{slug}','showBlogDetails'); //   
     Route::get('post/category/{id}/{slug}','postCatWiseBlog'); //   
}); 
//Vendor Details

Route::get('/vendor/detail/{id}',[IndexController::class,'vendorDetail'])->name('vendor.details');
Route::get('/all/vendors/',[IndexController::class,'allVendors'])->name('all.vendors');
Route::get('/category/wise/product/{id}/{slug}',[IndexController::class,'catWiseProd']);
Route::get('/subcategory/wise/product/{id}/{slug}',[IndexController::class,'subCatWiseProd']);
Route::get('/product/view/model/ajax/{id}',[IndexController::class,'productViewAjax']);

//Ajax Add To Cart 
Route::post('/ajax/cart/data/store/{id}',[CartController::class,'addToCart']);
//Get Product Data
Route::get('/ajax/product/mini/cart/',[CartController::class,'productMiniCart']);

//Remove Cart Items From Cart
Route::get('/ajax/remove/product/from/cartt/{id}',[CartController::class,'removeCartItem']);
//Ajax Product Deatl's Add To Cart 
Route::post('/ajax/product_details/cart/data/store/{id}', [CartController::class, 'addToCartDetailsProdData']);
//Add To Wish Lisst 
Route::post('/ajax/add-to-wishlist/{id}', [WishListController::class, 'addToWishList']);
Route::post('/ajax/add-to-compare/{id}',[CompareController::class,'addToCompare']); 
Route::post('/ajax/apply_coupon',[CartController::class,'applyCoupon']); 
Route::get('/ajax/cash_calculations',[CartController::class,'cashCalculations']);  
Route::get('/ajax/remove_coupon/',[CartController::class,'removeCoupon']);


Route::controller(ReviewController::class)->group(function()
{
     Route::post('/store/review','storeReview')->name('store.review');
     Route::get('/client/pending/reviews','clientPendingReviews')->name('client.pending.reviews'); 
     Route::get('/set/publish/{id}','reviewPublish')->name('review.publish'); 
     Route::get('/review/published/','reviewPublished')->name('client.published.reviews'); 
     Route::get('/delete/published/publish/{id}','deleteReview')->name('delete.publish.review'); 
    
});

Route::controller(IndexController::class)->group(function()
{
     Route::post('/search','searchProduct')->name('product.search'); 
     Route::post('/search-product','searchProductList'); 
});


//User All Routes Here 
Route::middleware(['auth', 'role:user'])->group(function () {
    //All Wishlist Routes here
Route::controller(WishListController::class)->group(function()
{
     Route::get('/wishlist','showWishList')->name('wish.list');
     Route::get('/ajax/wishlist_data/','getWishListData'); 
     Route::get('/ajax/remove-wishlist-item/{id}','removeWishListItem'); 
});
//All Compare Routes
Route::controller(CompareController::class)->group(function()
{
     Route::get('/compare','showCompareList')->name('compare');
     Route::get('/ajax/show-compare-products/','showCompareProducts');
     Route::post('/ajax/remove-compare-item/{id}','deleteCompareItem');
});
Route::get('/checkout',[CartController::class,'createCheckOut'])->name('checkout');  
Route::get('/ajax/get_districts/{id}',[CartController::class,'getDistricts']); 
Route::get('/ajax/get_states/{id}',[CartController::class,'getStates']); 
Route::post('/checkout/store/',[CartController::class,'checkoutStore'])->name('checkout.store');


//All Stripe Routes
Route::controller(StripeController::class)->group(function()
{
     Route::post('/stripe/order','stripeOrder')->name('stripe.order'); 
      Route::post('/cash/order','cashOrder')->name('cash.order');
   
}); 
//end All Stripe Routes
// All User Dashboad Routes
Route::controller(AllUserController::class)->group(function()
{
    Route::get('/user/account/page/','userAccountPage')->name('user.account.page');   
    Route::get('/user/change/password/','userChangePassword')->name('user.change.password'); 
    Route::get('/user/orders/page/','userOrderPage')->name('user.orders.page');
    Route::get('user/order_details/{order_id}','userOrderDetails');  
    Route::get('user/download_inovice/{order_id}','downloadInvoice');
    Route::post('/return/order/{order_id}','returnOrder')->name('return.order');
    Route::get('return/user/orders/page','returnOrdersPage')->name('return.orders.page');
    //////////User Order Track////////////
   Route::get('user/order/track','userTrackOrder')->name('user.track.order');
   Route::post('tracking/order/','trackingOrder')->name('tracking.order');
     
});

}); //End User Middleware Here
//All My CART Routes
Route::controller(CartController::class)->group(function()
{
     Route::get('/mycart','showMyCart')->name('mycart');
     Route::get('/ajax/show-cart-data/','showCartData');
     Route::get('/ajax/delete-mycart-item/{id}','deleteCartItem');
     Route::get('/ajax/decremnet-quantity/{id}','decrementCartItemQty');
     Route::get('/ajax/incremnet-quantity/{id}','incrementCartItemQty');
}); 
 
require __DIR__.'/auth.php';
 