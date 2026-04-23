<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\ProductController;

Route::middleware(['api.response.header'])->prefix('v1')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->middleware('validate.product.filter');
});
