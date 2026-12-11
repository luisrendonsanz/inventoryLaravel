<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/producto', [
    ProductController::class,
    'showProduct'
]);
Route::get('/producto/first', [
    ProductController::class,
    'getFirst'
]);

Route::delete("/producto/{id}", [
    ProductController::class,
    'deleteProduct'
]);

Route::post("/producto", [
    ProductController::class,
    'storeProduct'
]);

Route::put("/producto/{id}", [
    ProductController::class,
    "updateProduct"
]);

Route::patch("producto/{id}", [
    ProductController::class,
    'updatePatchProduct'
]);
