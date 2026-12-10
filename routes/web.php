<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/saludo/{nombre?}', function ($nombre = "") {
    return "Hola saludo " . $nombre;
});

Route::get('producto/{id}', [
    ProductController::class,
    'showProduct'
]);
