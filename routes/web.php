<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AllAdminController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Front\FrontIndexController;
use App\Http\Controllers\User\UserDashboardController;

Route::get('/', [FrontIndexController::class, 'index'])->name('front.index');

// Admin Group Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::post('/admin/profile/update', [AdminController::class, 'ProfileUpdate'])->name('admin.profile.update');
    Route::get('/admin/change/password', [AdminController::class, 'ChangePassword'])->name('admin.change.password');
    Route::post('/admin/update/password', [AdminController::class, 'UpdatePassword'])->name('admin.update.password');

    // all admin
    Route::get('/admin/all', [AllAdminController::class, 'AllAdmin'])->name('admin.all');
    Route::get('/admin/create', [AllAdminController::class, 'CreateAdmin'])->name('admin.create');
    Route::post('/admin/store', [AllAdminController::class, 'StoreAdmin'])->name('admin.store');
    Route::get('/admin/edit/{id}', [AllAdminController::class, 'EditAdmin'])->name('admin.edit');
    Route::post('/admin/update/{id}', [AllAdminController::class, 'UpdateAdmin'])->name('admin.update');
    Route::delete('/admin/delete/{id}', [AllAdminController::class, 'DeleteAdmin'])->name('admin.delete');

    Route::get('/admin/inactive/{id}', [AllAdminController::class, 'InactiveAdmin'])->name('inactive.admin.user');
    Route::get('/admin/active/{id}', [AllAdminController::class, 'ActiveAdmin'])->name('active.admin.user');

    // Banner Routes
    Route::get('/admin/banner', [BannerController::class, 'AllBanners'])->name('admin.banner.index');
    Route::post('/admin/banner/update/{id}', [BannerController::class, 'UpdateBanners'])->name('admin.banner.update');
});

Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/user/logout', [UserDashboardController::class, 'userlogout'])->name('user.logout');
    Route::post('/user/profile/update', [UserDashboardController::class, 'UserProfileUpdate'])->name('user.profile.update');
    Route::get('/user/change/password', [UserDashboardController::class, 'ChangePassword'])->name('user.change.password');
    Route::post('/user/update/password', [UserDashboardController::class, 'userUpdatePassword'])->name('user.update.password');
});

use App\Http\Controllers\Admin\CategoryController;

Route::get('/category', [CategoryController::class, 'index'])
    ->name('admin.category.index');

Route::get('/category/create', [CategoryController::class, 'create'])
    ->name('admin.category.create');

Route::post('/category/store', [CategoryController::class, 'store'])
    ->name('admin.category.store');

Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])
    ->name('admin.category.edit');

Route::post('/category/update/{id}', [CategoryController::class, 'update'])
    ->name('admin.category.update');

Route::delete('/category/delete/{id}', [CategoryController::class, 'destroy'])
    ->name('admin.category.delete');


use App\Http\Controllers\Admin\SubcategoryController;

Route::get('/subcategory', [SubcategoryController::class, 'index'])
    ->name('admin.subcategory.index');

Route::get('/subcategory/create', [SubcategoryController::class, 'create'])
    ->name('admin.subcategory.create');

Route::post('/subcategory/store', [SubcategoryController::class, 'store'])
    ->name('admin.subcategory.store');

Route::get('/subcategory/edit/{id}', [SubcategoryController::class, 'edit'])
    ->name('admin.subcategory.edit');

Route::post('/subcategory/update/{id}', [SubcategoryController::class, 'update'])
    ->name('admin.subcategory.update');

Route::delete('/subcategory/delete/{id}', [SubcategoryController::class, 'destroy'])
    ->name('admin.subcategory.delete');


    use App\Http\Controllers\Admin\MultiImageController;

Route::get('/multi-images', [MultiImageController::class, 'index'])
    ->name('admin.multi_image.index');

Route::get('/multi-images/create', [MultiImageController::class, 'create'])
    ->name('admin.multi_image.create');

Route::post('/multi-images/store', [MultiImageController::class, 'store'])
    ->name('admin.multi_image.store');

Route::get('/multi-images/edit/{id}', [MultiImageController::class, 'edit'])
    ->name('admin.multi_image.edit');

Route::post('/multi-images/update/{id}', [MultiImageController::class, 'update'])
    ->name('admin.multi_image.update');

Route::delete('/multi-images/delete/{id}', [MultiImageController::class, 'destroy'])
    ->name('admin.multi_image.delete');



    // search
    Route::post('/search', [FrontIndexController::class, 'SearchByDate'])->name('search');
    Route::post('post/search', [FrontIndexController::class, 'search'])->name('post.search');



    use App\Http\Controllers\Admin\VideoController;

Route::get('/video-galleries', [VideoController::class, 'index'])
    ->name('admin.video_gallery.index');

Route::get('/video-galleries/create', [VideoController::class, 'create'])
    ->name('admin.video_gallery.create');

Route::post('/video-galleries/store', [VideoController::class, 'store'])
    ->name('admin.video_gallery.store');

Route::get('/video-galleries/edit/{id}', [VideoController::class, 'edit'])
    ->name('admin.video_gallery.edit');

Route::post('/video-galleries/update/{id}', [VideoController::class, 'update'])
    ->name('admin.video_gallery.update');

Route::delete('/video-galleries/delete/{id}', [VideoController::class, 'destroy'])
    ->name('admin.video_gallery.delete');

 use App\Http\Controllers\Admin\LivetvController;
 Route::get('/livetv', [LivetvController::class, 'index'])->name('admin.livetv.index');
 Route::post('/livetv/update/{id}', [LivetvController::class, 'update'])->name('admin.livetv.update');

  use App\Http\Controllers\Admin\SeoController;
 Route::get('/seo/setting', [SeoController::class, 'index'])->name('admin.seo.index');
 Route::post('/seo/setting/update/{id}', [SeoController::class, 'update'])->name('admin.seo.update');


 use App\Http\Controllers\Admin\PostController;
 Route::get('/posts/{slug}', [PostController::class, 'postsDetails'])->name('posts.details');
 Route::get('/reporter/{id}', [PostController::class, 'ReporterNews'])->name('reporter.all.news');


 use App\Http\Controllers\Front\ReviewController;
 Route::post('/review/store/{post_id}', [ReviewController::class, 'StoreReview'])->name('store.review');
//  Route::get('/review/pending', [ReviewController::class, 'PendingReview'])->name('pending.review');
//  Route::get('/review/approve/{id}', [ReviewController::class, 'ApproveReview'])->name('approve.review');
//  Route::get('/review/published', [ReviewController::class, 'PublishedReview'])->name('published.review');
//  Route::get('/review/delete/{id}', [ReviewController::class, 'DeleteReview'])->name('delete.review');



Route::get('/post', [PostController::class, 'index'])
        ->name('post.index');

    Route::get('/post/create', [PostController::class, 'create'])
        ->name('post.create');

    Route::post('/post/store', [PostController::class, 'store'])
        ->name('post.store');

    Route::get('/post/edit/{id}', [PostController::class, 'edit'])
        ->name('post.edit');

    Route::post('/post/update/{id}', [PostController::class, 'update'])
        ->name('post.update');

    Route::delete('/post/delete/{id}', [PostController::class, 'destroy'])
        ->name('post.delete');








































Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
