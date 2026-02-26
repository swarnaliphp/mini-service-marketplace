<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Customer\CategoryController as CustomerCategoryController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Customer\ServiceController as CustomerServiceController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;


// Route::get('/', function () {
//     return view('welcome');
// });



Route::get('/login',[LoginController::class,'showLogin'])->name('login');
Route::post('/login',[LoginController::class,'login'])->name('login.post');

Route::get('/register',[RegisterController::class,'showRegister'])->name('register');
Route::post('/register',[RegisterController::class,'register'])->name('register.post');
Route::post('/logout',[LoginController::class,'logout'])->name('logout');

Route::middleware(['auth','role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('services', AdminServiceController::class);
        Route::get('/bookings', [AdminBookingController::class, 'index'])
            ->name('bookings.index');

        Route::get('/bookings/{id}/{status}',
            [AdminBookingController::class, 'updateStatus'])
            ->name('bookings.updateStatus');
});

Route::get('/', function () {
    return redirect()->route('customer.dashboard');
});
Route::middleware(['auth','role:Customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])
            ->name('dashboard');
    Route::get('/categories', [CustomerCategoryController::class, 'index'])
            ->name('categories.index');
    Route::get('/services', [CustomerServiceController::class, 'index'])
            ->name('services.index');
    Route::get('/category/{id}/services', [CustomerServiceController::class, 'byCategory'])
            ->name('category.services');

    Route::post('/service/{id}/book',[CustomerBookingController::class, 'store'])
            ->name('service.book');
});

