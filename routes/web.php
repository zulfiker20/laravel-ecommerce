<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Vendor\VendorController;
use App\Http\Controllers\Vendor\VendorProductController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\Admin\AdminSetupController;
use App\Http\Controllers\Admin\ReturnController;
use App\Http\Controllers\Front\ProductDetailController;
use App\Http\Controllers\User\UserWishlistController;
use App\Http\Controllers\User\UserCompareController;

Route::get('/product/details/{slug}', [ProductDetailController::class, 'ProductDetails'])->name('product.details');
Route::get('/category/{slug}', [ProductDetailController::class, 'CategoryDetails'])->name('category.details');
Route::get('/subcategory/{slug}', [ProductDetailController::class, 'SubcategoryDetails'])->name('subcategory.details');
Route::get('/product/view/modal/{id}', [ProductDetailController::class, 'ProductViewAjax']);

Route::post('/add-to-wishlist/{product_id}', [UserWishlistController::class, 'AddToWishList']);
Route::get('/wishlist', [UserWishlistController::class, 'WishList'])->name('wishlist');

Route::get('/get-wishlist-product', [UserWishlistController::class, 'GetWishlistProduct']);
Route::get('/wishlist-remove/{id}', [UserWishlistController::class, 'WishlistRemove']);

Route::post('/add-to-compare/{product_id}', [UserCompareController::class, 'AddToCompareList']);
Route::get('/compare', [UserCompareController::class, 'compare'])->name('compare');
Route::get('/get-compare-product', [UserCompareController::class, 'GetComparelistProduct']);
Route::get('/compare-remove/{id}', [UserCompareController::class, 'comparelistRemove']);

// Admin Group Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::post('/admin/profile/update', [AdminController::class, 'ProfileUpdate'])->name('admin.profile.update');
    Route::get('/admin/change/password', [AdminController::class, 'ChangePassword'])->name('admin.change.password');
    Route::post('/admin/update/password', [AdminController::class, 'UpdatePassword'])->name('admin.update.password');
});
Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');

// Vendor Group Routes
Route::middleware(['auth', 'role:vendor'])->group(function () {
    Route::get('/vendor/dashboard', [VendorController::class, 'index'])->name('vendor.dashboard');
    Route::get('/vendor/logout', [VendorController::class, 'logout'])->name('vendor.logout');
    Route::get('/vendor/profile', [VendorController::class, 'profile'])->name('vendor.profile');
    Route::post('/vendor/profile/update', [VendorController::class, 'ProfileUpdate'])->name('vendor.profile.update');
    Route::get('/vendor/change/password', [VendorController::class, 'ChangePassword'])->name('vendor.change.password');
    Route::post('/vendor/update/password', [VendorController::class, 'UpdatePassword'])->name('vendor.update.password');
});
Route::get('/vendor/login', [VendorController::class, 'login'])->name('vendor.login');


Route::get('/become/vendor', [VendorController::class, 'BecomeVendor'])->name('become.vendor');
Route::post('/vendor/register', [VendorController::class, 'VendorRegister'])->name('vendor.register');
Route::get('/inactive/vendor', [VendorController::class, 'InactiveVendor'])->name('inactive.vendor');
Route::get('/inactive/vendor/details/{id}', [VendorController::class, 'InactiveVendorDetails'])->name('inactive.vendor.details');
Route::get('/active/vendor/details/{id}', [VendorController::class, 'ActiveVendorDetails'])->name('active.vendor.details');
Route::post('/active/vendor/approve/{vendor_id}', [VendorController::class, 'ActiveVendorApprove'])->name('active.vendor.approve');
Route::post('/inactive/vendor/approve/{vendor_id}', [VendorController::class, 'InActiveVendorApprove'])->name('inactive.vendor.approve');
Route::get('/active/vendor', [VendorController::class, 'activeVendor'])->name('active.vendor');


Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/user/logout', [UserDashboardController::class, 'userlogout'])->name('user.logout');
    Route::get('/user/profile', [UserDashboardController::class, 'userprofile'])->name('user.profile');
    Route::post('/user/profile/update', [UserDashboardController::class, 'UserProfileUpdate'])->name('user.profile.update');
    //   change password
    Route::post('/user/update/password', [UserDashboardController::class, 'userUpdatePassword'])->name('user.update.password');

    Route::get('/user/order_details/{order_id}', [UserDashboardController::class, 'UserOrderDetails'])->name('user.order_details');
    Route::get('/user/invoice_download/{order_id}', [UserDashboardController::class, 'UserOrderInvoice'])->name('user.invoice_download');

    Route::post('/return/order/{order_id}', [UserDashboardController::class, 'ReturnOrder'])->name('return.order');
});


Route::get('/return/request', [ReturnController::class, 'ReturnRequest'])->name('return.request');
Route::get('/return/request/approved/{order_id}', [ReturnController::class, 'ReturnRequestApproved'])->name('return.request.approved');
Route::get('/complete/return/request', [ReturnController::class, 'CompleteReturnRequest'])->name('complete.return.request');

use App\Http\Controllers\Front\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('front.home');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';



use App\Http\Controllers\Admin\CategoryController as AdminCategory;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/category', [AdminCategory::class, 'index'])->name('category.index');
    Route::get('/category/create', [AdminCategory::class, 'create'])->name('category.create');
    Route::post('/category/store', [AdminCategory::class, 'store'])->name('category.store');
    Route::get('/category/edit/{id}', [AdminCategory::class, 'edit'])->name('category.edit');
    Route::post('/category/update/{id}', [AdminCategory::class, 'update'])->name('category.update');
    Route::delete('/category/delete/{id}', [AdminCategory::class, 'destroy'])->name('category.delete');
});

use App\Http\Controllers\Admin\SubcategoryController as AdminSubcategory;

Route::prefix('admin')->name('admin.')->group(function () {

    // Subcategory CRUD
    Route::get('subcategory', [AdminSubcategory::class, 'index'])->name('subcategory.index');
    Route::get('subcategory/create', [AdminSubcategory::class, 'create'])->name('subcategory.create');
    Route::post('subcategory/store', [AdminSubcategory::class, 'store'])->name('subcategory.store');
    Route::get('subcategory/edit/{id}', [AdminSubcategory::class, 'edit'])->name('subcategory.edit');
    Route::post('subcategory/update/{id}', [AdminSubcategory::class, 'update'])->name('subcategory.update');
    Route::delete('subcategory/delete/{id}', [AdminSubcategory::class, 'destroy'])->name('subcategory.delete');
    Route::get('/subcategory/ajax/{category_id}', [AdminSubcategory::class, 'GetSubCategory']);
});





use App\Http\Controllers\Admin\AdminBrandController;

Route::get('admin/brands', [AdminBrandController::class, 'index'])
    ->name('admin.brand.index');

Route::get('admin/brands/create', [AdminBrandController::class, 'create'])
    ->name('admin.brand.create');

Route::post('admin/brands/store', [AdminBrandController::class, 'store'])
    ->name('admin.brand.store');

Route::get('admin/brands/edit/{id}', [AdminBrandController::class, 'edit'])
    ->name('admin.brand.edit');

Route::post('admin/brands/update/{id}', [AdminBrandController::class, 'update'])
    ->name('admin.brand.update');

Route::delete('admin/brands/delete/{id}', [AdminBrandController::class, 'destroy'])
    ->name('admin.brand.delete');

use App\Http\Controllers\Admin\AdminBannerController;

Route::get('admin/banners', [AdminBannerController::class, 'index'])
    ->name('admin.banner.index');

Route::get('admin/banners/create', [AdminBannerController::class, 'create'])
    ->name('admin.banner.create');

Route::post('admin/banners/store', [AdminBannerController::class, 'store'])
    ->name('admin.banner.store');

Route::get('admin/banners/edit/{id}', [AdminBannerController::class, 'edit'])
    ->name('admin.banner.edit');

Route::post('admin/banners/update/{id}', [AdminBannerController::class, 'update'])
    ->name('admin.banner.update');

Route::delete('admin/banners/delete/{id}', [AdminBannerController::class, 'destroy'])
    ->name('admin.banner.delete');

use App\Http\Controllers\Admin\AdminSliderController;

Route::get('admin/slider', [AdminSliderController::class, 'index'])
    ->name('admin.slider.index');

Route::get('admin/slider/create', [AdminSliderController::class, 'create'])
    ->name('admin.slider.create');

Route::post('admin/slider/store', [AdminSliderController::class, 'store'])
    ->name('admin.slider.store');

Route::get('admin/slider/edit/{id}', [AdminSliderController::class, 'edit'])
    ->name('admin.slider.edit');

Route::post('admin/slider/update/{id}', [AdminSliderController::class, 'update'])
    ->name('admin.slider.update');

Route::delete('admin/slider/delete/{id}', [AdminSliderController::class, 'destroy'])
    ->name('admin.slider.delete');



// Coupon CRUD Routes
use App\Http\Controllers\Admin\AdminCouponController;

Route::get('admin/coupon', [AdminCouponController::class, 'index'])->name('admin.coupon.index');
Route::get('admin/coupon/create', [AdminCouponController::class, 'create'])->name('admin.coupon.create');
Route::post('admin/coupon/store', [AdminCouponController::class, 'store'])->name('admin.coupon.store');
Route::get('admin/coupon/edit/{id}', [AdminCouponController::class, 'edit'])->name('admin.coupon.edit');
Route::post('admin/coupon/update/{id}', [AdminCouponController::class, 'update'])->name('admin.coupon.update');
Route::delete('admin/coupon/delete/{id}', [AdminCouponController::class, 'destroy'])->name('admin.coupon.delete');


use App\Http\Controllers\Admin\AdminRoleController;

Route::prefix('admin')->name('admin.')->group(function () {

    // Permission CRUD
    Route::get('/permission', [AdminRoleController::class, 'index'])->name('permission.index');
    Route::get('/permission/create', [AdminRoleController::class, 'create'])->name('permission.create');
    Route::post('/permission/store', [AdminRoleController::class, 'store'])->name('permission.store');
    Route::get('/permission/edit/{id}', [AdminRoleController::class, 'edit'])->name('permission.edit');
    Route::post('/permission/update/{id}', [AdminRoleController::class, 'update'])->name('permission.update');
    Route::delete('/permission/delete/{id}', [AdminRoleController::class, 'destroy'])->name('permission.delete');

    // Role CRUD
    Route::get('/role', [AdminRoleController::class, 'roleIndex'])->name('role.index');
    Route::get('/role/create', [AdminRoleController::class, 'roleCreate'])->name('role.create');
    Route::post('/role/store', [AdminRoleController::class, 'roleStore'])->name('role.store');
    Route::get('/role/edit/{id}', [AdminRoleController::class, 'roleEdit'])->name('role.edit');
    Route::post('/role/update/{id}', [AdminRoleController::class, 'roleUpdate'])->name('role.update');
    Route::delete('/role/delete/{id}', [AdminRoleController::class, 'roleDestroy'])->name('role.delete');

    // roles permissions 
    Route::get('all/role', [AdminRoleController::class, 'AllRoleIndex'])->name('all.role.index');
    Route::get('all/role/create', [AdminRoleController::class, 'AllRoleCreate'])->name('all.role.create');
    Route::post('all/role/store', [AdminRoleController::class, 'AllRoleStore'])->name('all.role.store');
    Route::get('all/role/edit/{id}', [AdminRoleController::class, 'AllRoleEdit'])->name('all.role.edit');
    Route::post('all/role/update/{id}', [AdminRoleController::class, 'AllRoleUpdate'])->name('all.role.update');
    Route::delete('all/role/delete/{id}', [AdminRoleController::class, 'AllRoleDestroy'])->name('all.role.delete');
});


Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/user', [AdminSetupController::class, 'index'])->name('user.index');
    Route::get('/user/create', [AdminSetupController::class, 'create'])->name('user.create');
    Route::post('/user/store', [AdminSetupController::class, 'store'])->name('user.store');
    Route::get('/user/edit/{id}', [AdminSetupController::class, 'edit'])->name('user.edit');
    Route::post('/user/update/{id}', [AdminSetupController::class, 'update'])->name('user.update');
    Route::delete('/user/delete/{id}', [AdminSetupController::class, 'destroy'])->name('user.delete');
});


use App\Http\Controllers\Admin\AdminProductController;

// Product CRUD Routes

Route::get('admin/product', [AdminProductController::class, 'index'])->name('admin.product.index');
Route::get('admin/product/create', [AdminProductController::class, 'create'])->name('admin.product.create');
Route::post('admin/product/store', [AdminProductController::class, 'store'])->name('admin.product.store');
Route::get('admin/product/edit/{id}', [AdminProductController::class, 'edit'])->name('admin.product.edit');
Route::post('admin/product/update/{id}', [AdminProductController::class, 'update'])->name('admin.product.update');
Route::delete('admin/product/delete/{id}', [AdminProductController::class, 'destroy'])->name('admin.product.delete');


Route::get('/product/stock' , [AdminProductController::class, 'ProductStock'])->name('product.stock');




// Vendor Product CRUD Routes

Route::get('vendor/product', [VendorProductController::class, 'index'])->name('vendor.product.index');
Route::get('vendor/product/create', [VendorProductController::class, 'create'])->name('vendor.product.create');
Route::post('vendor/product/store', [VendorProductController::class, 'store'])->name('vendor.product.store');
Route::get('vendor/product/edit/{id}', [VendorProductController::class, 'edit'])->name('vendor.product.edit');
Route::post('vendor/product/update/{id}', [VendorProductController::class, 'update'])->name('vendor.product.update');
Route::delete('vendor/product/delete/{id}', [VendorProductController::class, 'destroy'])->name('vendor.product.delete');

use App\Http\Controllers\Vendor\VendorOrderController;

// Vendor order  Routes
Route::get('/vendor/order', [VendorOrderController::class, 'VendorOrder'])->name('vendor.order');

use App\Http\Controllers\Admin\ActiveUserController;

Route::get('/all/user', [ActiveUserController::class, 'AllUser'])->name('all-user');
Route::get('/all/vendor', [ActiveUserController::class, 'AllVendor'])->name('all-vendor');

use App\Http\Controllers\Admin\AdminDivisionController;
Route::get('/division', [AdminDivisionController::class, 'index'])->name('admin.division.index');
Route::get('/division/create', [AdminDivisionController::class, 'create'])->name('admin.division.create');
Route::post('/division/store', [AdminDivisionController::class, 'store'])->name('admin.division.store');
Route::get('/division/edit/{id}', [AdminDivisionController::class, 'edit'])->name('admin.division.edit');
Route::post('/division/update/{id}', [AdminDivisionController::class, 'update'])->name('admin.division.update');
Route::delete('/division/delete/{id}', [AdminDivisionController::class, 'destroy'])->name('admin.division.delete');


use App\Http\Controllers\Admin\AdminDistrictController;
// District CRUD
Route::get('/district', [AdminDistrictController::class, 'index'])->name('admin.district.index');
Route::get('/district/create', [AdminDistrictController::class, 'create'])->name('admin.district.create');
Route::post('/district/store', [AdminDistrictController::class, 'store'])->name('admin.district.store');
Route::get('/district/edit/{id}', [AdminDistrictController::class, 'edit'])->name('admin.district.edit');
Route::post('/district/update/{id}', [AdminDistrictController::class, 'update'])->name('admin.district.update');
Route::delete('/district/delete/{id}', [AdminDistrictController::class, 'destroy'])->name('admin.district.delete');



use App\Http\Controllers\Admin\AdminStateController;

Route::get('/state', [AdminStateController::class, 'index'])
    ->name('admin.state.index');

Route::get('/state/create', [AdminStateController::class, 'create'])
    ->name('admin.state.create');

Route::post('/state/store', [AdminStateController::class, 'store'])
    ->name('admin.state.store');

Route::get('/state/edit/{id}', [AdminStateController::class, 'edit'])
    ->name('admin.state.edit');

Route::post('/state/update/{id}', [AdminStateController::class, 'update'])
    ->name('admin.state.update');

Route::delete('/state/delete/{id}', [AdminStateController::class, 'destroy'])
    ->name('admin.state.delete');

Route::get('/admin/division/ajax/{division_id}', [AdminStateController::class, 'GetDiv']);


use App\Http\Controllers\Admin\AdminBlogCategoryController;
// Blog Category CRUD
Route::get('/blog-categories', [AdminBlogCategoryController::class, 'index'])
    ->name('admin.blog_category.index');

Route::get('/blog-categories/create', [AdminBlogCategoryController::class, 'create'])
    ->name('admin.blog_category.create');

Route::post('/blog-categories/store', [AdminBlogCategoryController::class, 'store'])
    ->name('admin.blog_category.store');

Route::get('/blog-categories/edit/{id}', [AdminBlogCategoryController::class, 'edit'])
    ->name('admin.blog_category.edit');

Route::post('/blog-categories/update/{id}', [AdminBlogCategoryController::class, 'update'])
    ->name('admin.blog_category.update');

Route::delete('/blog-categories/delete/{id}', [AdminBlogCategoryController::class, 'destroy'])
    ->name('admin.blog_category.delete');



use App\Http\Controllers\Admin\AdminBlogPostController;

Route::get('/blog-post', [AdminBlogPostController::class, 'index'])
    ->name('admin.blog_post.index');

Route::get('/blog-post/create', [AdminBlogPostController::class, 'create'])
    ->name('admin.blog_post.create');

Route::post('/blog-post/store', [AdminBlogPostController::class, 'store'])
    ->name('admin.blog_post.store');

Route::get('/blog-post/edit/{id}', [AdminBlogPostController::class, 'edit'])
    ->name('admin.blog_post.edit');

Route::post('/blog-post/update/{id}', [AdminBlogPostController::class, 'update'])
    ->name('admin.blog_post.update');

Route::delete('/blog-post/delete/{id}', [AdminBlogPostController::class, 'destroy'])
    ->name('admin.blog_post.delete');


use App\Http\Controllers\Front\HomeBlogController;

Route::get('/blog', [HomeBlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [HomeBlogController::class, 'details'])->name('blog.details');
Route::get('/blog/category/{slug}', [HomeBlogController::class, 'category'])->name('blog.category');


use App\Http\Controllers\Front\FrontReviewController;

Route::post('/reviews/store/{product}', [FrontReviewController::class, 'store'])->name('reviews.store');


use App\Http\Controllers\Admin\AdminReviewController;

Route::get('/reviews/index', [AdminReviewController::class, 'index'])->name('admin.reviews.index');
Route::get('/review/approve/{id}', [AdminReviewController::class, 'ReviewApprove'])->name('review.approve');
Route::get('/review/publish', [AdminReviewController::class, 'PublishReview'])->name('review.publish');
Route::delete('/reviews/delete/{id}', [AdminReviewController::class, 'destroy'])->name('admin.reviews.destroy');


use App\Http\Controllers\Front\FrontShopController;

Route::get('/shop', [FrontShopController::class, 'index'])->name('shop.index');
Route::post('/shop/filter', [FrontShopController::class, 'filter'])->name('shop.filter');

use App\Http\Controllers\Front\FrontCartController;

Route::post('/cart/data/store/{id}', [FrontCartController::class, 'AddToCart']);
Route::get('/product/mini/cart', [FrontCartController::class, 'AddMiniCart']);
Route::get('/minicart/product/remove/{rowId}', [FrontCartController::class, 'RemoveMiniCart']);


// cart page
Route::get('/mycart', [FrontCartController::class, 'mycart'])->name('mycart');
Route::get('/get-cart-product', [FrontCartController::class, 'GetCartProduct']);
Route::get('/cart-remove/{rowId}', [FrontCartController::class, 'CartRemove']);
Route::get('/cart-decrement/{rowId}', [FrontCartController::class, 'CartDecrement']);
Route::get('/cart-increment/{rowId}', [FrontCartController::class, 'CartIncrement']);


// apply coupon
Route::post('/coupon-apply', [FrontCartController::class, 'CouponApply']);
Route::get('/coupon-calculation', [FrontCartController::class, 'CouponCalculation']);
Route::get('/coupon-remove', [FrontCartController::class, 'CouponRemove']);

// checkout
Route::get('/checkout', [FrontCartController::class, 'CheckoutCreate'])->name('checkout');

use App\Http\Controllers\User\UsercheckoutController;

Route::get('/district-get/ajax/{division_id}', [UsercheckoutController::class, 'DistrictGetAjax']);
Route::get('/state-get/ajax/{district_id}', [UsercheckoutController::class, 'StateGetAjax']);

Route::post('/checkout/store', [UsercheckoutController::class, 'CheckoutStore'])->name('checkout.store');





use App\Http\Controllers\Admin\OrderController;

Route::get('/pending/order', [OrderController::class, 'PendingOrder'])->name('pending.order');
Route::get('/admin/confirm/order', [OrderController::class, 'ConfirmOrder'])->name('admin.confirm.order');
Route::get('/admin/processing/order', [OrderController::class, 'ProcessingOrder'])->name('admin.processing.order');
Route::get('/admin/picked/order', [OrderController::class, 'PickedOrder'])->name('admin.picked.order');

Route::get('/admin/order_details/{order_id}', [OrderController::class, 'OrderDetails'])->name('admin.order_details');
Route::get('/pending/confirm/{order_id}', [OrderController::class, 'PendingToConfirm'])->name('pending-confirm');
Route::get('/confirm/processing/{order_id}', [OrderController::class, 'ConfirmToProcess'])->name('confirm-processing');
Route::get('/processing/delivered/{order_id}', [OrderController::class, 'ProcessToDelivered'])->name('processing-delivered');

Route::get('/admin/invoice/download/{order_id}', [OrderController::class, 'AdminInvoiceDownload'])->name('admin.invoice.download');
