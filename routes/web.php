<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('auth.login');
});

/**
 * route for admin
 */

//group route with prefix "admin"
Route::prefix('admin')->group(function () {

    //group route with middleware "auth"
    Route::group(['middleware' => 'auth'], function() {
        
        //route dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard.index');

        //route category
        Route::resource('/category', CategoryController::class, ['as' => 'admin']);

        //route product
        Route::resource('/product', ProductController::class, ['as' => 'admin']);

        //route order
        Route::resource('/order', OrderController::class, ['except' => ['create', 'store', 'edit', 'update', 'destroy'], 'as' => 'admin']);

        //route customer
        Route::get('/customer', [CustomerController::class, 'index'])->name('admin.customer.index');

        //route slider
        Route::resource('/slider', SliderController::class, ['except' => ['show', 'create', 'edit', 'update'], 'as' => 'admin']);
         // Edit
    Route::get('slider/{id}/edit', [SliderController::class, 'edit'])
        ->name('admin.slider.edit');

    // Update
    Route::put('slider/{id}', [SliderController::class, 'update'])
        ->name('admin.slider.update');
        //profile
        Route::get('/profile', [ProfileController::class, 'index'])->name('admin.profile.index');

        //route user
        Route::resource('/user', UserController::class, ['except' => ['show'], 'as' => 'admin']);
    });
});

// ADMIN (pasang middleware auth jika mau)
Route::middleware(['auth'])->group(function () {

    Route::get('/admin/about', [AboutController::class, 'edit'])
        ->name('admin.about.edit');

    Route::post('/admin/about', [AboutController::class, 'update'])
        ->name('admin.about.update');

});