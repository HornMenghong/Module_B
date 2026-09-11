<?php

use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/products.json', [ProductApiController::class, 'index'])->name('api.products.index');
Route::get('/products/{gtin}.json', [ProductApiController::class, 'show'])->name('api.products.show');
