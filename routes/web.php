<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ContactController;




Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/product', function () {
    return view('product');
});

Route::get('/transport', function () {
    return view('transport');
});




// Register
Route::get('/register',[UserController::class,'showRegister']);
Route::post('/register',[UserController::class,'register'])->name('register');

// Login
Route::get('/login',[UserController::class,'showLogin']);
Route::post('/login',[UserController::class,'login'])->name('login');

// Logout
Route::post('/logout',[UserController::class,'logout'])->name('logout');


// Authenticated routes

Route::middleware(['auth'])->group(function(){

    // User dashboard
    Route::get('/dashboard',[UserController::class,'dashboard']);

    // Order form
    Route::get('/order',[OrderController::class,'showForm']);

    // Contact page
    Route::get('/contact', function () {
        return view('/contact');
    });

    // Save order
    Route::post('/order',[OrderController::class,'store'])->name('order.store');

});


//Admin Auth

Route::middleware(['auth','admin'])->group(function(){

Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
Route::get('/admin/orders',[OrderController::class,'index']);

Route::get('/admin/products',[ProductController::class,'index']);

Route::get('/admin/customers',[AdminController::class,'customers']);

Route::get('/admin/products/create',[ProductController::class,'create']);

    // Store product
    Route::post('/admin/products',[ProductController::class,'store'])
        ->name('products.store');

    // Edit product
    Route::get('/admin/products/{id}/edit',[ProductController::class,'edit']);

    // Update product
    Route::put('/admin/products/{id}',[ProductController::class,'update'])
        ->name('products.update');

    // Delete product
    Route::delete('/admin/products/{id}',[ProductController::class,'destroy'])
        ->name('products.delete');


//     Orders Management


    // Order details
    Route::get('/admin/orders/{id}',[OrderController::class,'show'])
        ->name('orders.show');

    // Update order status
    Route::post('/admin/orders/{id}/status',[OrderController::class,'updateStatus'])
        ->name('orders.status');

    // Update order amounts
    Route::post('/admin/orders/{id}/update-amounts',[OrderController::class,'updateAmounts'])
        ->name('orders.updateAmounts');





    // Customer order history
    Route::get('/admin/customers/{id}/history',[AdminController::class,'customerHistory'])
        ->name('customers.history');


});

Route::get('/my-orders',[OrderController::class,'userOrders'])->name('user.orders');



//for ddelete order
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    // baaki routes...
});


//for delete customer

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::delete('/customers/{customer}', [CustomerController::class, 'delete'])->name('customers.delete');  // /delete नको
});


// Invoice route
Route::prefix('admin')->name('admin.')->group(function () {
    // ... other routes
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
});

// User profile and orders

Route::middleware(['auth'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/my-orders', [UserController::class, 'viewOrders'])->name('user.orders');
    Route::get('/user/profile', [UserController::class, 'showProfile'])->name('user.profile');
});


// Invoice view for users
Route::middleware('auth')->group(function () {
    Route::get('/user/invoice/{id}', [UserController::class, 'viewInvoice'])->name('user.invoice');
});

Route::get('/user/invoice/{id}', [UserController::class, 'viewInvoice'])->name('user.invoice');



Route::post('/enquiry', [UserController::class, 'saveEnquiry']);

Route::get('/admin/enquiries', [AdminController::class, 'enquiries']);

//contact us

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');



Route::get('/admin/customers', [CustomerController::class, 'index'])
    ->name('customers.index');