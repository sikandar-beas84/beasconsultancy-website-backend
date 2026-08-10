<?php

use App\Http\Controllers\api\CommonController;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\UsersController;
use App\Http\Controllers\api\VisitorController;
use App\Http\Controllers\api\dashboardController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/visitor/track', [VisitorController::class, 'track']);

Route::middleware(['secure.api'])->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::post('/home', [CommonController::class, 'index']);
    Route::post('/get-home-common', [CommonController::class, 'get_home_common']);
    Route::post('/get-home-contactus', [CommonController::class, 'get_home_contactus']);
    Route::post('/get-home-menus', [CommonController::class, 'get_home_menus']);
    Route::post('/get-home-services', [CommonController::class, 'get_home_services']);
    Route::post('/get-home-industries', [CommonController::class, 'get_home_industries']);
    Route::post('/get-home-aboutus', [CommonController::class, 'get_home_aboutus']);
    Route::post('/get-home-testimonials', [CommonController::class, 'get_home_testimonials']);
    Route::post('/get-home-technologies', [CommonController::class, 'get_home_technologies']);
    Route::post('/get-home-partners', [CommonController::class, 'get_home_partners']);
    Route::post('/get-home-clients', [CommonController::class, 'get_home_clients']);
    Route::post('/get-home-projects', [CommonController::class, 'get_home_projects']);
    Route::post('/get-home-banners', [CommonController::class, 'get_home_banners']);
    Route::post('/get-home-blogs', [CommonController::class, 'get_home_blogs']);
    Route::post('/get-menus', [CommonController::class, 'menus']);
    Route::post('/get-menu-contents', [CommonController::class, 'menuContents']);
    Route::post('/get-logo', [CommonController::class, 'fetchLogo']);
    Route::post('/get-contact', [CommonController::class, 'fetchContact']);
    Route::post('/get-careers', [CommonController::class, 'fetchCareer']);
    Route::post('/get-experts', [CommonController::class, 'fetchExperts']);
    Route::post('/get-projects', [CommonController::class, 'fetchProjects']);
    Route::post('/get-indv-project', [CommonController::class, 'fetchProjectById']);
    Route::post('/get-menu-careers', [CommonController::class, 'fetchMenuCareer']);
    Route::post('/get-menu-aboutus', [CommonController::class, 'fetchMenuAboutUs']);
    Route::post('/get-menu-industries', [CommonController::class, 'fetchMenuIndustries']);
    Route::post('/get-menu-services', [CommonController::class, 'fetchMenuServices']);
    Route::post('/save-customer-enquiry', [CommonController::class, 'saveCustomerEnquiry']);
    Route::post('/apply-job', [CommonController::class, 'saveApplyJob']);
    Route::post('/get-menu-skills', [CommonController::class, 'fetchMenuSkills']);
    Route::post('/get-casestudy-by-slug', [CommonController::class, 'fetchCasestudyBySlug']);
    Route::post('/get-individual-project', [CommonController::class, 'fetchIndividualCasestudy']);
    Route::post('/get-menu-casestudy', [CommonController::class, 'fetchMenuCasestudy']);
    Route::post('/get-common-aboutus', [CommonController::class, 'fetchCommonAboutus']);

    Route::post('/get-seo', [CommonController::class, 'fetchSeo']);
    Route::post('/get-seo-by-id', [CommonController::class, 'fetchSeoById']);
    Route::post('/get-seo-by-slug', [CommonController::class, 'fetchSeoBySlug']);
    Route::post('/get-socials', [CommonController::class, 'fetchSocials']);
    Route::post('/get-faq', [CommonController::class, 'fetchFaqs']);
    Route::post('/get-all-common', [CommonController::class, 'fetchAllCommon']);
    Route::post('/save-blog-comment', [CommonController::class, 'saveBlogComment']);
    Route::post('/get-blogs', [CommonController::class, 'fetchBlogs']);
    Route::post('/get-blog-by-slug', [CommonController::class, 'fetchBlogBySlug']);
    Route::post('/get-clients', [CommonController::class, 'fetchClients']);

});

Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::post('/user', [UsersController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']); 
    Route::post('/dashboard-data', [dashboardController::class, 'data']);
});

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
