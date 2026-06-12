<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

Route::get('/', fn() => view('home'))->name('home');
Route::get('/home', fn() => view('home'))->name('home.page');

// Auth routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Categories page
Route::get('/categories', [CategoryController::class, 'index']);

// Payment page
Route::get('/payment', function () {
    return view('payment');
})->name('payment.page');

// Vendor routes
Route::get('/vendor/register', [VendorController::class, 'create'])->name('vendor.create');
Route::post('/vendor/register', [VendorController::class, 'store'])->name('vendor.store');
Route::get('/vendor/pending', [VendorController::class, 'thankyou'])->name('vendor.pending');
Route::get('/vendor/status/check', [VendorController::class, 'checkStatus'])->middleware('auth');
Route::get('/admin/vendors', [VendorController::class, 'index'])->name('admin.vendors.index');

// Vendor store page - only for approved vendors (middleware for auth + vendor.approved)
Route::middleware(['auth', 'vendor.approved'])->group(function () {
    Route::get('/vendor/create_store', [VendorController::class, 'showStorePage'])->name('vendor.create_store');
});

// Admin dashboard & vendor management routes
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/categories', function () {
    return view('categories'); // because your file is in views/, not views/admin/
})->name('admin.categories');
Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');

// Vendor approval actions
Route::post('/admin/vendors/{vendor}/approve', [VendorController::class, 'approve'])->name('admin.vendors.approve');
Route::post('/admin/vendors/{vendor}/reject', [VendorController::class, 'reject'])->name('admin.vendors.reject');

// Vendor CRUD actions for admin
Route::get('/admin/vendors/{vendor}/edit', [AdminController::class, 'editVendor'])->name('admin.vendors.edit');
Route::put('/admin/vendors/{vendor}', [AdminController::class, 'updateVendor'])->name('admin.vendors.update');
Route::delete('/admin/vendors/{vendor}', [VendorController::class, 'destroy'])->name('admin.vendors.delete');

Route::get('/products', [ProductController::class, 'index'])->name('product.index');
Route::get('/product/create/{id}', [ProductController::class, 'create'])->name('product.create');
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');

Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
Route::put('/product/{id}', [ProductController::class, 'update'])->name('product.update');
Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
Route::get('/store/{vendor}', [ProductController::class, 'productsByStore'])->name('store.products');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// Order submission route (already exists)
Route::post('/submit-order', [OrderController::class, 'store'])->name('order.submit');

// Customer routes
Route::get('/admin/customer/{id}', [AdminController::class, 'viewCustomer'])->name('admin.viewCustomer');
Route::get('/admin/customers', [\App\Http\Controllers\AdminController::class, 'customers'])->name('admin.customers');
Route::get('/admin/products', [\App\Http\Controllers\AdminController::class, 'products'])->name('admin.products');
// NEW ROUTES for main navigation sections - NOW JUST RETURN THE HOME VIEW
Route::get('/about-us', function () {
    return view('home'); // Render home view
})->name('about.us');

Route::get('/templates', function () {
    return view('home'); // Render home view
})->name('templates.page');

Route::get('/feedback', function () {
    return view('home'); // Render home view
})->name('feedback.page');

Route::get('/contact', function () {
    return view('home'); // Render home view
})->name('contact.page');

Route::get('/my-vendors', [VendorController::class, 'userVendors'])->middleware('auth')->name('vendors.user');

Route::get('/my-orders', [OrderController::class, 'myOrders'])
    ->middleware('auth')
    ->name('orders.history');

