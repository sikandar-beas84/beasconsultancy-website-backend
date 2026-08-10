<?php

use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ExpertController;
use App\Http\Controllers\LogoController;
use App\Http\Controllers\ContactusController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\TechnologiesController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\SeometaController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Auth::check() ? Redirect::route('dashboard') : view('auth.login');
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    
    Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard');

    // -------------------- Superadmin Routes --------------------
    Route::middleware(['role:superadmin'])->group(function () {
        Route::get('/users', [UsersController::class, 'index'])->name('users');
        Route::get('/user/add', [UsersController::class, 'add'])->name('user_add');
        Route::post('/user/store', [UsersController::class, 'store'])->name('users_store');
        Route::get('/user/edit/{id}', [UsersController::class, 'edit'])->name('user_edit');
        Route::post('/user/editsave', [UsersController::class, 'editsave'])->name('user_edit_save');
        Route::post('/user/delete', [UsersController::class, 'delete'])->name('user_delete');
        Route::get('/user/profile/{id}', [UsersController::class, 'profile'])->name('user_profile');

        Route::resource('banners', BannerController::class);
        Route::resource('menus', MenuController::class);
        Route::resource('clients', ClientController::class);
        Route::resource('careers', CareerController::class);
        Route::resource('projects', ProjectController::class);
        Route::resource('contactuses', ContactusController::class);
        Route::resource('logos', LogoController::class);
        Route::resource('experts', ExpertController::class);
        Route::resource('socials', SocialController::class);
        Route::resource('blogs', BlogController::class);
        Route::get('/blogs/contents/{id}', [BlogController::class, 'content'])->name('blogs.content');

        Route::get('/menus/contents/{id}', [MenuController::class, 'contents'])->name('menus.contents');
        Route::post('/menus/store-contents', [MenuController::class, 'storeContents'])->name('menus.store-contents');
        Route::get('/menus/view-contents/{id}', [MenuController::class, 'viewContents'])->name('menus.view-contents');

        Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials');
        Route::get('/testimonial/add', [TestimonialController::class, 'add'])->name('testimonial_add');
        Route::post('/testimonial/store', [TestimonialController::class, 'store'])->name('testimonial_store');
        Route::get('/testimonial/edit/{id}', [TestimonialController::class, 'edit'])->name('testimonial_edit');
        Route::post('/testimonial/update-save', [TestimonialController::class, 'editsave'])->name('testimonial_update_save');
        Route::post('/testimonial/delete', [TestimonialController::class, 'delete'])->name('testimonial_delete');

        Route::get('/technologies', [TechnologiesController::class, 'index'])->name('technologies');
        Route::get('/technology/add', [TechnologiesController::class, 'add'])->name('technologies_add');
        Route::post('/technology/store', [TechnologiesController::class, 'store'])->name('technologies_store');
        Route::get('/technology/edit/{id}', [TechnologiesController::class, 'edit'])->name('technologies_edit');
        Route::post('/technology/update-save', [TechnologiesController::class, 'editsave'])->name('technologies_update_save');
        Route::post('/technology/delete', [TechnologiesController::class, 'delete'])->name('technologies_delete');

        Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery_list');
        Route::get('/gallery/add', [GalleryController::class, 'create'])->name('gallery_add');
        Route::post('/gallery/store', [GalleryController::class, 'store'])->name('gallery_store');
        Route::get('/gallery/edit/{id}', [GalleryController::class, 'edit'])->name('gallery_edit');
        Route::put('/gallery/update-save', [GalleryController::class, 'editsave'])->name('gallery_update_save');
        Route::post('/gallery/delete', [GalleryController::class, 'delete'])->name('gallery_delete');

        Route::get('/common', [CommonController::class, 'index'])->name('common_list');
        Route::get('/common/add', [CommonController::class, 'create'])->name('common_add');
        Route::post('/common/store', [CommonController::class, 'store'])->name('common_store');
        Route::get('/common/edit/{id}', [CommonController::class, 'edit'])->name('common_edit');
        Route::put('/common/update-save', [CommonController::class, 'editsave'])->name('common_update_save');
        Route::post('/common/delete', [CommonController::class, 'delete'])->name('common_delete');

        Route::resource('seometas', SeometaController::class);
        
    });

    // -------------------- Admin Routes --------------------
    Route::middleware(['role:superadmin,admin'])->group(function () {
        Route::get('/applicants', [ApplicantController::class, 'index'])->name('applicants_list');
        Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries_list');
    });

    // -------------------- Normal User Routes --------------------
    Route::middleware(['role:superadmin,user'])->group(function () {
        Route::resource('seometas', SeometaController::class)->only(['create', 'edit', 'update', 'index', 'show']);
        Route::get('/visitor', [SeometaController::class, 'getVisitorData'])->name('visitor.data');

    });

});
