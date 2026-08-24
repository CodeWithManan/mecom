<div class="sidebar-wrapper" data-simplebar="true">
   <div class="sidebar-header">
      <div>
         <img src="{{ asset('adminbackend/assets/images/logo-icon.png') }}" class="logo-icon" alt="logo icon">
      </div>
      <div>
         <h4 class="logo-text">Admin</h4>
      </div>
      <div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
      </div>
   </div>
   <!--navigation-->
   <ul class="metismenu" id="menu">
      <li>
         <a href="{{ route('admin.dashboard') }}">
            <div class="parent-icon"><i class='bx bx-cookie'></i>
            </div>
            <div class="menu-title">Dashboard</div>
         </a>
      </li>
      @if(Auth::user()->can('brand.menu'))
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='bx bx-home-circle'></i>
            </div>
            <div class="menu-title">Brand</div>
         </a>
         <ul>
            @if(Auth::user()->can('brand.list'))
            <li><a href="{{ route('all.brands') }}"><i class="bx bx-right-arrow-alt"></i>All Brands</a>
            </li>
            @endif
            @if(Auth::user()->can('brand.add'))
            <li> <a href="{{ route('add.brands') }}"><i class="bx bx-right-arrow-alt"></i>Add Brands</a>
            </li>
            @endif
         </ul>
      </li>
      @endif
         @if(Auth::user()->can('cat.menu'))
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Categories</div>
         </a>
         <ul>
             @if(Auth::user()->can('category.list'))
            <li> <a href="{{ route('all.categories') }}"><i class="bx bx-right-arrow-alt"></i>All Categories</a>
            </li>
            @endif
             @if(Auth::user()->can('category.add'))
            <li> <a href="{{ route('add.categories') }}"><i class="bx bx-right-arrow-alt"></i>Add Category</a>
            </li>
            @endif
         </ul>
      </li>
      @endif
       @if(Auth::user()->can('subcategory.menu'))
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Sub Categories</div>
         </a>
         <ul>  
             @if(Auth::user()->can('subcategory.list'))
            <li> <a href="{{ route('all.subcategories') }}"><i class="bx bx-right-arrow-alt"></i>All SubCategories</a>
            </li>
            @endif
            @if(Auth::user()->can('subcategory.add'))
            <li> <a href="{{ route('add.subcategories') }}"><i class="bx bx-right-arrow-alt"></i>Add SubCategory</a>
            </li>
            @endif
         </ul>
      </li>
      @endif
       @if(Auth::user()->can('product.menu'))
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Product Manager</div>
         </a>
         <ul>
             @if(Auth::user()->can('product.list'))
            <li> <a href="{{ route('all.products') }}"><i class="bx bx-right-arrow-alt"></i>All Products</a> 
            </li>
            @endif
             @if(Auth::user()->can('product.add'))
            <li> <a href="{{ route('add.products') }}"><i class="bx bx-right-arrow-alt"></i>Add Product</a>
            </li>
            @endif
         </ul>
      </li>
      @endif
      @if(Auth::user()->can('slider.menu'))
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Slider Manager</div>
         </a>
         <ul>
            @if(Auth::user()->can('slider.list'))
            <li> <a href="{{ route('all.sliders') }}"><i class="bx bx-right-arrow-alt"></i>All Sliders</a>
            </li>
            @endif
            @if(Auth::user()->can('slider.add'))
            <li> <a href="{{ route('add.slider') }}"><i class="bx bx-right-arrow-alt"></i>Add Slider</a>
            </li>
            @endif
         </ul>
      </li>
      @endif
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Banner Manager</div>
         </a>
         <ul>
            <li> <a href="{{ route('all.banners') }}"><i class="bx bx-right-arrow-alt"></i>All Banners</a>
            </li>
            <li> <a href="{{ route('add.banner') }}"><i class="bx bx-right-arrow-alt"></i>Add Banner</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Vendor Manage</div>
         </a>
         <ul>
            <li> <a href="{{ route('inactive.vendor') }}"><i class="bx bx-right-arrow-alt"></i>Inactive Vendor</a>
            </li>
            <li> <a href="{{ route('active.vendor') }}"><i class="bx bx-right-arrow-alt"></i>Active Vendor</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Coupon System</div>
         </a>
         <ul>
            <li> <a href="{{ route('all.coupons') }}"><i class="bx bx-right-arrow-alt"></i>All Coupons</a>
            </li>
            <li> <a href="{{ route('add.coupons') }}"><i class="bx bx-right-arrow-alt"></i>Add Coupon</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Shipping Area</div>
         </a>
         <ul>
            <li> <a href="{{ route('all.divisions') }}"><i class="bx bx-right-arrow-alt"></i>All Divisions</a>
            </li>
            <li> <a href="{{ route('all.districts') }}"><i class="bx bx-right-arrow-alt"></i>All Districts</a>
            </li>
            <li> <a href="{{ route('all.states') }}"><i class="bx bx-right-arrow-alt"></i>All States</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Orders</div>
         </a>
         <ul>
            <li> <a href="{{ route('pending.orders') }}"><i class="bx bx-right-arrow-alt"></i>Pending Orders</a>
            </li>
            <li> <a href="{{ route('admin.confirmed.order') }}"><i class="bx bx-right-arrow-alt"></i>Confirmed Order</a>
            </li>
            <li> <a href="{{ route('admin.processing.order') }}"><i class="bx bx-right-arrow-alt"></i>Processing Orders</a>
            </li>
            <li> <a href="{{ route('admin.delivered.order') }}"><i class="bx bx-right-arrow-alt"></i>Delivered Orders</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Return Orders</div>
         </a>
         <ul>
            <li> <a href="{{ route('return.request') }}"><i class="bx bx-right-arrow-alt"></i>Return  Request</a>
            </li>
            <li> <a href="{{ route('return.complete.request') }}"><i class="bx bx-right-arrow-alt"></i>Complete Return Requests</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Report Manager</div>
         </a>
         <ul>
            <li> <a href="{{ route('report.view') }}"><i class="bx bx-right-arrow-alt"></i>Report View</a>
            </li>
            <li> <a href="{{ route('report.view_by_customer') }}"><i class="bx bx-right-arrow-alt"></i>Report View By Customer</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">User Manager</div>
         </a>
         <ul>
            <li> <a href="{{ route('report.view') }}"><i class="bx bx-right-arrow-alt"></i>All User</a>
            </li>
            <li> <a href="{{ route('all.vendor') }}"><i class="bx bx-right-arrow-alt"></i>All Vendor</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Blog Manager</div>
         </a>
         <ul>
            <li> <a href="{{ route('admin.blog.category') }}"><i class="bx bx-right-arrow-alt"></i>All Blog Categories</a>
            </li>
            <li> <a href="{{ route('admin.blog.post') }}"><i class="bx bx-right-arrow-alt"></i>Blog Post</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Review Manager</div>
         </a>
         <ul>
            <li> <a href="{{ route('client.pending.reviews') }}"><i class="bx bx-right-arrow-alt"></i>Pending Reviews</a>
            </li>
            <li> <a href="{{ route('client.published.reviews') }}"><i class="bx bx-right-arrow-alt"></i>Published Reviews</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Site Setting Manager</div>
         </a>
         <ul>
            <li> <a href="{{ route('site.setting') }}"><i class="bx bx-right-arrow-alt"></i>Site Seting</a>
            </li>
            <li> <a href="{{ route('seo.setting') }}"><i class="bx bx-right-arrow-alt"></i>SEO Seting</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Stock</div>
         </a>
         <ul>
            <li> <a href="{{ route('product.stock') }}"><i class="bx bx-right-arrow-alt"></i>Stock</a>
            </li>
         </ul>
      </li>
      <li class="menu-label">Role & Permissions Elements</li>
      <li>
         <a class="has-arrow" href="javascript:;">
            <div class="parent-icon"><i class='bx bx-bookmark-heart'></i>
            </div>
            <div class="menu-title">Role & Permissions</div>
         </a>
         <ul>
            <li> <a href="#"><i class="bx bx-right-arrow-alt"></i>Role & Permissions</a>
            </li>
            <li> <a href="{{route('all.permissions')}}"><i class="bx bx-right-arrow-alt"></i>All Permissions</a>
            </li>
            <li> <a href="{{route('all.roles')}}"><i class="bx bx-right-arrow-alt"></i>All Roles</a>
            </li>
            <li> <a href="{{ route('add.role.permission') }}"><i class="bx bx-right-arrow-alt"></i>Roles In Permission</a>
            </li>
            <li> <a href="{{ route('all.role.permission') }}"><i class="bx bx-right-arrow-alt"></i>All Roles In Permission</a>
            </li>
         </ul>
      </li>
      <li>
         <a class="has-arrow" href="javascript:;">
            <div class="parent-icon"><i class='bx bx-bookmark-heart'></i>
            </div>
            <div class="menu-title">Admin Manager</div>
         </a>
         <ul>
            
            <li> <a href="{{route('all.admin')}}"><i class="bx bx-right-arrow-alt"></i>All Admin</a>
            </li>
           
         </ul>
      </li>
      <li>
         <a class="has-arrow" href="javascript:;">
            <div class="parent-icon"><i class="bx bx-repeat"></i>
            </div>
            <div class="menu-title">Content</div>
         </a>
         <ul>
            <li> <a href="content-grid-system.html"><i class="bx bx-right-arrow-alt"></i>Grid System</a>
            </li>
            <li> <a href="content-typography.html"><i class="bx bx-right-arrow-alt"></i>Typography</a>
            </li>
            <li> <a href="content-text-utilities.html"><i class="bx bx-right-arrow-alt"></i>Text Utilities</a>
            </li>
         </ul>
      </li>
      <li>
         <a class="has-arrow" href="javascript:;">
            <div class="parent-icon"> <i class="bx bx-donate-blood"></i>
            </div>
            <div class="menu-title">Icons</div>
         </a>
         <ul>
            <li> <a href="icons-line-icons.html"><i class="bx bx-right-arrow-alt"></i>Line Icons</a>
            </li>
            <li> <a href="icons-boxicons.html"><i class="bx bx-right-arrow-alt"></i>Boxicons</a>
            </li>
            <li> <a href="icons-feather-icons.html"><i class="bx bx-right-arrow-alt"></i>Feather Icons</a>
            </li>
         </ul>
      </li>
      <li class="menu-label">Charts & Maps</li>
      <li>
         <a class="has-arrow" href="javascript:;">
            <div class="parent-icon"><i class="bx bx-line-chart"></i>
            </div>
            <div class="menu-title">Charts</div>
         </a>
         <ul>
            <li> <a href="charts-apex-chart.html"><i class="bx bx-right-arrow-alt"></i>Apex</a>
            </li>
            <li> <a href="charts-chartjs.html"><i class="bx bx-right-arrow-alt"></i>Chartjs</a>
            </li>
            <li> <a href="charts-highcharts.html"><i class="bx bx-right-arrow-alt"></i>Highcharts</a>
            </li>
         </ul>
      </li>
      <li>
         <a href="https://themeforest.net/user/codervent" target="_blank">
            <div class="parent-icon"><i class="bx bx-support"></i>
            </div>
            <div class="menu-title">Support</div>
         </a>
      </li>
   </ul>
   <!--end navigation-->
</div>