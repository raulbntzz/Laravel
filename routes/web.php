<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaControllerRBM;

Route::resource('categorias-rbm', CategoriaControllerRBM::class);

Route::get('/', function () {
    return redirect()->route('categorias-rbm.index');
});
