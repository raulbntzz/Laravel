<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataViewController;

Route::get('/', [DataViewController::class, 'index'])->name('data.view');
