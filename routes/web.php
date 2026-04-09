<?php

use App\Http\Controllers\ProductController;

Route::resource('products', ProductController::class);
Route::get('/dashboard', [ProductController::class, 'dashboard']);
