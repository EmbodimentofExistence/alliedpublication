<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;
use App\Http\Controllers\PublicUserController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\BookCategoryController;
use App\Http\Controllers\BookSubCategoryController;
use App\Http\Controllers\BookChildCategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\UserDistrictController;
use App\Http\Controllers\SliderImagesController;
use App\Http\Controllers\TestimonialsController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminUserController;

Route::get('/', [FrontendController::class, 'getHomePage']);
Route::get('/aboutus', fn () => view('frontend.about'));
Route::get('/services', [FrontendController::class, 'getServices']);
Route::get('/contactus', fn () => view('frontend.contact'));
Route::get('/books', [FrontendController::class, 'getBooksData']);
Route::get('/searchresults', [FrontendController::class, 'getSearchResults']);
Route::get('/register', [FrontendController::class, 'forRegisteration'])->name('register');
Route::get('/login', fn () => view('frontend.login'))->name('login');
Route::get('/forgetpassword', fn () => view('frontend.forgetpassword'))->name('password.request');

Route::post('/addContactForm', [MailController::class, 'sendContactForm']);
Route::post('/registerUser', [PublicUserController::class, 'store'])->middleware('throttle:10,1');
Route::post('/user-login', [PublicUserController::class, 'login'])->middleware('throttle:6,1');
Route::post('/user-forgetpassword', [PublicUserController::class, 'forgetPassword'])->middleware('throttle:6,1')->name('password.email');
Route::get('/changepassword/{token}', [PublicUserController::class, 'showResetForm'])->name('password.reset');
Route::post('/changeUserPassword', [PublicUserController::class, 'updatePassword'])->middleware('throttle:6,1')->name('password.update');

Route::get('/login/google', [AuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

Route::middleware('auth:web')->group(function () {
    Route::get('/userdashboard', [PublicUserController::class, 'getPublicUserDetails']);
    Route::post('/logout-user', [PublicUserController::class, 'logout'])->name('logout');
});

Route::get('/adminlogin', fn () => view('backend.login'))->name('admin.login');
Route::post('/admin-login', [AdminUserController::class, 'login'])->middleware('throttle:6,1')->name('admin.authenticate');

Route::middleware('auth:admin')->group(function () {
    Route::post('/admin-logout', [AdminUserController::class, 'logout'])->name('admin.logout');
    Route::get('/admin-dashboard', fn () => view('backend.dashboard'))->name('admin.dashboard');
    Route::get('/admin-services', [ServicesController::class, 'index']);
    Route::post('/postServices', [ServicesController::class, 'store']);
    Route::get('/editservicesData/{id}', [ServicesController::class, 'edit']);
    Route::post('/updateservicesData/{id}', [ServicesController::class, 'update']);
    Route::get('/deleteServicesData/{id}', [ServicesController::class, 'destroy']);

    Route::get('/catagory', [BookCategoryController::class, 'index']);
    Route::post('/postCatagory', [BookCategoryController::class, 'store']);
    Route::get('/editCategory/{id}', [BookCategoryController::class, 'edit']);
    Route::post('/updateCategory/{id}', [BookCategoryController::class, 'update']);
    Route::get('/deleteCatagory/{id}', [BookCategoryController::class, 'destroy']);

    Route::get('/subCatagory', [BookSubCategoryController::class, 'index']);
    Route::post('/postsubCatagory', [BookSubCategoryController::class, 'store']);
    Route::get('/editsubCategory/{id}', [BookSubCategoryController::class, 'edit']);
    Route::post('/updateSubCategory/{id}', [BookSubCategoryController::class, 'update']);
    Route::get('/deleteSubCatagory/{id}', [BookSubCategoryController::class, 'destroy']);

    Route::get('/childCatagory', [BookChildCategoryController::class, 'index']);
    Route::post('/postchildCatagory', [BookChildCategoryController::class, 'store']);
    Route::get('/deletechildCatagory/{id}', [BookChildCategoryController::class, 'destroy']);

    Route::get('/author', [AuthorController::class, 'index']);
    Route::post('/postAuthor', [AuthorController::class, 'store']);
    Route::get('/editAuthor/{id}', [AuthorController::class, 'edit']);
    Route::post('/updateAuthor/{id}', [AuthorController::class, 'update']);
    Route::get('/deleteAuthor/{id}', [AuthorController::class, 'destroy']);

    Route::get('/userrole', [UserRoleController::class, 'index']);
    Route::post('/postUserRoles', [UserRoleController::class, 'store']);
    Route::get('/editUserRole/{id}', [UserRoleController::class, 'edit']);
    Route::post('/updateUserRole/{id}', [UserRoleController::class, 'update']);
    Route::get('/deleteUserRole/{id}', [UserRoleController::class, 'destroy']);

    Route::get('/userdistrict', [UserDistrictController::class, 'index']);
    Route::post('/postUserDistrict', [UserDistrictController::class, 'store']);
    Route::get('/editUserDistrict/{id}', [UserDistrictController::class, 'edit']);
    Route::post('/updateUserDistrict/{id}', [UserDistrictController::class, 'update']);
    Route::get('/deleteUserDistrict/{id}', [UserDistrictController::class, 'destroy']);

    Route::get('/acceptuser', [PublicUserController::class, 'acceptuser']);
    Route::post('/updateUser/{id}', [PublicUserController::class, 'updateUser']);

    Route::get('/sliderimages', [SliderImagesController::class, 'index']);
    Route::post('/postSliderImages', [SliderImagesController::class, 'store']);
    Route::get('/editSliderImages/{id}', [SliderImagesController::class, 'edit']);
    Route::post('/updateSliderImages/{id}', [SliderImagesController::class, 'update']);
    Route::get('/deleteSliderImages/{id}', [SliderImagesController::class, 'destroy']);

    Route::get('/reviews', [TestimonialsController::class, 'index']);
    Route::post('/postReviews', [TestimonialsController::class, 'store']);
    Route::get('/editReviews/{id}', [TestimonialsController::class, 'edit']);
    Route::post('/updateReviews/{id}', [TestimonialsController::class, 'update']);
    Route::get('/deleteReviews/{id}', [TestimonialsController::class, 'destroy']);

    Route::get('/footers', [FooterController::class, 'index']);
    Route::post('/postFooters', [FooterController::class, 'store']);
    Route::get('/editFooters/{id}', [FooterController::class, 'edit']);
    Route::post('/updateFooters/{id}', [FooterController::class, 'update']);
    Route::get('/deleteFooters/{id}', [FooterController::class, 'destroy']);

    Route::get('/team', [TeamController::class, 'index']);
    Route::post('/postTeams', [TeamController::class, 'store']);
    Route::get('/editteam/{id}', [TeamController::class, 'edit']);
    Route::post('/updateTeams/{id}', [TeamController::class, 'update']);
    Route::get('/deleteteam/{id}', [TeamController::class, 'destroy']);

    Route::get('/addbooks', [BookController::class, 'index']);
    Route::post('/postBooks', [BookController::class, 'store']);
    Route::get('/editBooks/{id}', [BookController::class, 'edit']);
    Route::post('/updateBooks/{id}', [BookController::class, 'update']);
    Route::get('/deleteBooks/{id}', [BookController::class, 'destroy']);
});
