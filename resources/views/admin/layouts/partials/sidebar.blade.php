<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="assets/images/logo-icon.png" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">Rukada</h4>
        </div>
        <div class="toggle-icon ms-auto">
            <i class="bx bx-arrow-to-left"></i>
        </div>
    </div>

    <!-- Navigation -->
    <ul class="metismenu" id="menu">

        <!-- Dashboard -->
        <li>
            <a href="{{ route('admin.dashboard') }}">
                <div class="menu-title">Dashboard</div>
            </a>
        </li>

        <!-- Application -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Application</div>
            </a>

            <ul>
                @if (Auth::user()->can('category.menu'))
                    <li>
                        <a href="{{ route('admin.category.index') }}">
                            <i class="bx bx-right-arrow-alt"></i>Category
                        </a>
                    </li>
                @endif

                @if (Auth::user()->can('subcategory.menu'))
                    <li>
                        <a href="{{ route('admin.subcategory.index') }}">
                            <i class="bx bx-right-arrow-alt"></i>Subcategory
                        </a>
                    </li>
                @endif

                @if (Auth::user()->can('brand.menu'))
                    <li>
                        <a href="{{ route('admin.brand.index') }}">
                            <i class="bx bx-right-arrow-alt"></i>Brand
                        </a>
                    </li>
                @endif

                @if (Auth::user()->can('banner.menu'))
                    <li>
                        <a href="{{ route('admin.banner.index') }}">
                            <i class="bx bx-right-arrow-alt"></i>Banner
                        </a>
                    </li>
                @endif
                @if (Auth::user()->can('slider.menu'))
                    <li>
                        <a href="{{ route('admin.slider.index') }}">
                            <i class="bx bx-right-arrow-alt"></i>Slider
                        </a>
                    </li>
                @endif
                @if (Auth::user()->can('coupon.menu'))
                    <li>
                        <a href="{{ route('admin.coupon.index') }}">
                            <i class="bx bx-right-arrow-alt"></i>Coupon
                        </a>
                    </li>
                @endif
            </ul>
        </li>

        <!-- Roles & Permissions -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Roles & Permissions</div>
            </a>

            <ul>
                <li>
                    <a href="{{ route('admin.permission.index') }}">
                        <i class="bx bx-right-arrow-alt"></i>Permissions
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.role.index') }}">
                        <i class="bx bx-right-arrow-alt"></i>Roles
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.all.role.create') }}">
                        <i class="bx bx-right-arrow-alt"></i>Add Roles and Permissions
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.all.role.index') }}">
                        <i class="bx bx-right-arrow-alt"></i>Roles and Permissions
                    </a>
                </li>
            </ul>
        </li>

        <!-- Admin -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Admin</div>
            </a>

            <ul>
                <li>
                    <a href="{{ route('admin.user.index') }}">
                        <i class="bx bx-right-arrow-alt"></i>Admin
                    </a>
                </li>
            </ul>
        </li>
        @if (Auth::user()->can('product.menu'))
            <!-- Products -->
            <li>
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon">
                        <i class="bx bx-category"></i>
                    </div>
                    <div class="menu-title">Products</div>
                </a>

                <ul>
                    <li>
                        <a href="{{ route('admin.product.index') }}">
                            <i class="bx bx-right-arrow-alt"></i>Products
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        <!-- Shipping Area -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Shipping Area</div>
            </a>

            <ul>
                <li>
                    <a href="{{ route('admin.division.index') }}">
                        <i class="bx bx-right-arrow-alt"></i>Divisions
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.district.index') }}">
                        <i class="bx bx-right-arrow-alt"></i>Districts
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.state.index') }}">
                        <i class="bx bx-right-arrow-alt"></i>States
                    </a>
                </li>
            </ul>
        </li>

        <!-- Blog Area -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Blog Area</div>
            </a>

            <ul>
                <li>
                    <a href="{{ route('admin.blog_category.index') }}">
                        <i class="bx bx-right-arrow-alt"></i>Categories
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.blog_post.index') }}">
                        <i class="bx bx-right-arrow-alt"></i>Posts
                    </a>
                </li>
            </ul>
        </li>

        <!-- Review Manage -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Review Manage</div>
            </a>

            <ul>
                <li>
                    <a href="{{ route('admin.reviews.index') }}">
                        <i class="bx bx-right-arrow-alt"></i>Pending Review
                    </a>
                </li>

                <li>
                    <a href="{{ route('review.publish') }}">
                        <i class="bx bx-right-arrow-alt"></i>Publish Review
                    </a>
                </li>
            </ul>
        </li>

        <!-- Order Manage -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class="bx bx-cart"></i>
                </div>
                <div class="menu-title">Order Manage</div>
            </a>

            <ul>
                <li>
                    <a href="{{ route('pending.order') }}">
                        <i class="bx bx-right-arrow-alt"></i>Pending Order
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.confirm.order') }}">
                        <i class="bx bx-right-arrow-alt"></i>Confirm Order
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.processing.order') }}">
                        <i class="bx bx-right-arrow-alt"></i>Processing Order
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.picked.order') }}">
                        <i class="bx bx-right-arrow-alt"></i>Picked Order
                    </a>
                </li>
            </ul>
        </li>

        <!-- Return Order -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class="bx bx-cart"></i>
                </div>
                <div class="menu-title">Return Order</div>
            </a>

            <ul>
                <li>
                    <a href="{{ route('return.request') }}">
                        <i class="bx bx-right-arrow-alt"></i>Return Request
                    </a>
                </li>

                <li>
                    <a href="{{ route('complete.return.request') }}">
                        <i class="bx bx-right-arrow-alt"></i>Complete Request
                    </a>
                </li>
            </ul>
        </li>

        <!-- Additional Menu -->
        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon">
                    <i class="bx bx-bookmark-heart"></i>
                </div>
                <div class="menu-title">Additional Menu</div>
            </a>

            <ul>
                <!-- Add submenu items here -->
            </ul>
        </li>

         <!-- vendor Manage -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class="bx bx-category"></i>
                </div>
                <div class="menu-title">vendor Manage</div>
            </a>

            <ul>
                <li>
                    <a href="{{ route('inactive.vendor') }}">
                        <i class="bx bx-right-arrow-alt"></i>inactive vendor
                    </a>
                </li>

                <li>
                    <a href="{{ route('active.vendor') }}">
                        <i class="bx bx-right-arrow-alt"></i>active vendor
                    </a>
                </li>
            </ul>
        </li>

         <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class="bx bx-category"></i>
                </div>
                <div class="menu-title">User manage</div>
            </a>

            <ul>
                <li>
                    <a href="{{ route('all-user') }}">
                        <i class="bx bx-right-arrow-alt"></i>users
                    </a>
                </li>

               

                <li>
                    <a href="{{ route('all-vendor') }}">
                        <i class="bx bx-right-arrow-alt"></i>vendor
                    </a>
                </li>
            </ul>
        </li>
        
         <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class="bx bx-category"></i>
                </div>
                <div class="menu-title">stock manage</div>
            </a>

            <ul>
                <li>
                    <a href="{{ route('product.stock') }}">
                        <i class="bx bx-right-arrow-alt"></i>stocks
                    </a>
                </li>

               

            </ul>
        </li>

    </ul>
    <!-- End Navigation -->
</div>
