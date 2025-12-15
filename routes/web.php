<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\PropertyListingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminListingController;
use App\Http\Controllers\Front\AgencyController;
use App\Http\Controllers\Admin\AdminAgencyController;
use App\Http\Controllers\Admin\AdminMetroController;
use App\Http\Controllers\Admin\AdminComplexController;
use App\Http\Controllers\Front\ComplexController;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth - Front/User
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Agency
Route::get('/agencies', [AgencyController::class, 'index'])->name('front.agencies.index');
Route::get('/agencies/create', [AgencyController::class, 'create'])->name('front.agencies.create');
Route::post('/agencies', [AgencyController::class, 'store'])->name('front.agencies.store');
Route::get('/agencies/{id}/edit', [AgencyController::class, 'edit'])->name('front.agencies.edit');
Route::get('/agencies/{id}', [AgencyController::class, 'show'])->name('front.agencies.show');
Route::put('/agencies/{id}', [AgencyController::class, 'update'])->name('front.agencies.update');
Route::delete('/agencies/{id}', [AgencyController::class, 'destroy'])->name('front.agencies.destroy');
Route::get('/agencies/{id}/detail', [AgencyController::class, 'showDetail'])->name('front.agencies.detail');

// Property Listings - Front/User
Route::get('/property_listing/{id}', [PropertyListingController::class, 'show'])->name('front.property_listing.show');
Route::get('/front/property_listing', [PropertyListingController::class, 'index'])->name('front.property_listing.index');
Route::get('/front/property_listing/{id}', [PropertyListingController::class, 'show'])->name('front.listing.show');
Route::get('/front/add-listing', [PropertyListingController::class, 'userCreate'])->name('front.listing.create');
Route::post('/front/add-listing', [PropertyListingController::class, 'store'])->name('front.listing.store');
Route::get('/front/property_listing/{id}/edit', [PropertyListingController::class, 'edit'])->name('front.listing.edit');
Route::put('/front/listing/{id}/update', [PropertyListingController::class, 'update'])->name('front.listing.update');
Route::delete('/front/listing/{id}/image/{imageIndex}', [PropertyListingController::class, 'deleteImage'])->name('front.listing.deleteImage');
Route::get('/front/listing/{id}/toggle-status', [PropertyListingController::class, 'toggleStatus'])->name('front.listing.toggleStatus');
Route::delete('/front/listing/{id}/destroy', [PropertyListingController::class, 'destroy'])->name('front.listing.destroy');
Route::get('/property_listing/{id}/detail', [PropertyListingController::class, 'showDetail'])->name('front.property_listing.detail');

//Complex
Route::get('/complex', [ComplexController::class, 'index'])->name('front.complex.index');
Route::get('/complex/create', [ComplexController::class, 'create'])->name('front.complex.create');
Route::post('/complex', [ComplexController::class, 'store'])->name('front.complex.store');
Route::get('/complex/{id}/edit', [ComplexController::class, 'edit'])->name('front.complex.edit');
Route::put('/complex/{id}', [ComplexController::class, 'update'])->name('front.complex.update');
Route::delete('/complex/{id}', [ComplexController::class, 'destroy'])->name('front.complex.destroy');
Route::get('/complex/{id}', [ComplexController::class, 'show'])->name('front.complex.show'); // Ən sonda
Route::get('/complex/{id}/detail', [ComplexController::class, 'showDetail'])->name('front.complex.detail');

//==================================================================================================
//==================================================================================================
//==================================================================================================
//==================================================================================================
//==================================================================================================

// Admin Dashboard
Route::get('/super', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

// Admin Users
Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
Route::get('/admin/users/{id}/listings', [UserController::class, 'listings'])->name('admin.users.listings');

// Admin Categories
Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
Route::get('/admin/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
Route::post('/admin/categories/store', [CategoryController::class, 'store'])->name('admin.categories.store');
Route::get('/admin/categories/{id}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
Route::put('/admin/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

// Admin Listings
Route::get('/admin/listings', [AdminListingController::class, 'index'])->name('admin.listings.index');
Route::get('/admin/listings/{id}/edit', [AdminListingController::class, 'edit'])->name('admin.listings.edit');
Route::post('/admin/listings/{id}/update', [AdminListingController::class, 'update'])->name('admin.listings.update');
Route::get('/admin/listings/{id}/toggle-status', [AdminListingController::class, 'toggleStatus'])->name('admin.listings.toggleStatus');
Route::delete('/admin/listings/{id}/delete', [AdminListingController::class, 'destroy'])->name('admin.listings.destroy');
Route::delete('/admin/listings/{id}/image/{imageIndex}', [AdminListingController::class, 'deleteImage'])->name('admin.listings.deleteImage');

//Admin - Agency
Route::get('/admin/agencies', [AdminAgencyController::class, 'index'])->name('admin.agencies.index');
Route::get('/admin/agencies/{id}/edit', [AdminAgencyController::class, 'edit'])->name('admin.agencies.edit');
Route::post('/admin/agencies/{id}', [AdminAgencyController::class, 'update'])->name('admin.agencies.update');
Route::delete('/admin/agencies/{id}', [AdminAgencyController::class, 'destroy'])->name('admin.agencies.destroy');
Route::post('/admin/agencies/{id}/toggle', [AdminAgencyController::class, 'toggleStatus'])->name('admin.agencies.toggle');
Route::get('/admin/agencies/{id}/listings', [AdminAgencyController::class, 'listings'])->name('admin.agencies.listings');

//Admin - Metro
Route::get('/admin/metros', [AdminMetroController::class, 'index'])->name('admin.metros.index');
Route::get('/admin/metros/create', [AdminMetroController::class, 'create'])->name('admin.metros.create');
Route::post('/admin/metros/store', [AdminMetroController::class, 'store'])->name('admin.metros.store');
Route::get('/admin/metros/{id}/edit', [AdminMetroController::class, 'edit'])->name('admin.metros.edit');
Route::put('/admin/metros/{id}', [AdminMetroController::class, 'update'])->name('admin.metros.update');
Route::delete('/admin/metros/{id}', [AdminMetroController::class, 'destroy'])->name('admin.metros.destroy');

//Admin - Complex
Route::get('/admin/complex', [AdminComplexController::class, 'index'])->name('admin.complex.index');
Route::get('/admin/complex/{id}/edit', [AdminComplexController::class, 'edit'])->name('admin.complex.edit');
Route::put('/admin/complex/{id}', [AdminComplexController::class, 'update'])->name('admin.complex.update');
Route::delete('/admin/complex/{id}', [AdminComplexController::class, 'destroy'])->name('admin.complex.destroy');
Route::post('/admin/complex/store', [AdminComplexController::class, 'store'])->name('admin.complex.store'); // yeni kompleks yaratmaq üçün
