<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductRBMController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::resource('products', ProductRBMController::class);
