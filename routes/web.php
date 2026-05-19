<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BannerController;
// 1. مسارات الـ Front
Route::get('/', [FrontController::class, 'index'])->name('index');
Route::get('/todo', [FrontController::class, 'about'])->name('todo');
Route::get('/video', [FrontController::class, 'video'])->name('video');
Route::get('/locations', [FrontController::class, 'locations'])->name('locations');
Route::get('/hotels', [FrontController::class, 'hotels'])->name('hotels');
Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
Route::get('/destination/{slug}', [FrontController::class, 'hotelDetails'])->name('front.destination.details');
// 2 route (Admin)
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

     Route::resource('banner', App\Http\Controllers\Admin\BannerController::class);
     Route::resource('destinations', App\Http\Controllers\Admin\DestinationController::class);
     Route::resource('hotels', App\Http\Controllers\Admin\HotelController::class);

});

// 3. route (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
