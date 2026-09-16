<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Auth\ReviewController;
use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\gtinController;
use Illuminate\Support\Facades\Route;

Route::prefix('xx_module_b')->group(function () {

    // Default Landing
    Route::get('/', function () {
        if (auth()->check() || session('admin_authenticated')) {
            return redirect()->route('dashboard');
        }

        return redirect()->route('signup');
    })->name('home');

    // User Auth Routes
    Route::get('/signin', [UserController::class, 'showLogin'])->name('login');
    Route::post('/signin', [UserController::class, 'login'])->name('login.post');
    Route::get('/signup', [UserController::class, 'showSignup'])->name('signup');
    Route::post('/signup', [UserController::class, 'signup'])->name('signup.post');
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    
    // Admin Auth Routes
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Admin Management Routes
    Route::middleware('admin.auth')->group(function () {

        // Companies
        Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::get('/companies/new', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
        Route::get('/companies/inactive', [CompanyController::class, 'inactive'])->name('companies.inactive');
        Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');
        Route::get('/companies/{company}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
        Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
        Route::patch('/companies/{company}/activate', [CompanyController::class, 'activate'])->name('companies.activate');
        Route::patch('/companies/{company}/deactivate', [CompanyController::class, 'deactivate'])->name('companies.deactivate');

        // Categories
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Products
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/new', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{gtin}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{gtin}', [ProductController::class, 'update'])->name('products.update');
        Route::patch('/products/{gtin}/hide', [ProductController::class, 'hide'])->name('products.hide');
        Route::patch('/products/{gtin}/unhide', [ProductController::class, 'unhide'])->name('products.unhide');
        Route::delete('/products/{gtin}', [ProductController::class, 'destroy'])->name('products.destroy');

        Route::post('/products/{gtin}/image', [ProductController::class, 'uploadImage'])->name('admin.products.image.upload');
        Route::delete('/products/{gtin}/image', [ProductController::class, 'destroyImage'])->name('admin.products.image.destroy');
    });

    // Shared Routes
    Route::middleware('dashboard.auth')->group(function () {

        Route::get('/dashboard', [dashboardController::class, 'dashboard'])->name('dashboard');
<<<<<<< HEAD
        Route::get('/products/{gtin}', [ProductController::class, 'show'])->name('products.show');
        Route::get('/gtin', [gtinController::class, 'index'])->name('gtin');
        Route::post('/gtin', [GtinController::class, 'verify'])->name('gtin.verify.submit');
    });

    // User Routes
    Route::middleware('auth')->group(function () {

        Route::post('/products/{gtin}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('/profile', [UserController::class, 'editProfile'])->name('profile.edit');
        Route::post('/profile/avatar', [UserController::class, 'updateAvatar'])->name('profile.avatar.update');
=======

        Route::get('/products/{gtin}', [ProductController::class, 'show'])->name('products.show');

        Route::get('/gtin', [gtinController::class, 'index'])->name('gtin');

        Route::post('/gtin', [GtinController::class, 'verify'])->name('gtin.verify.submit');
    });

    // User Routes
    Route::middleware('auth')->group(function () {

        Route::post('/products/{gtin}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

        Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');

        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('/profile', [UserController::class, 'editProfile'])->name('profile.edit');

        Route::post('/profile/avatar', [UserController::class, 'updateAvatar'])->name('profile.avatar.update');

>>>>>>> 2b2ee98dbe44c2e9a443c9d9399bd05f24e097ef
        Route::delete('/profile/avatar', [UserController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
    });
});