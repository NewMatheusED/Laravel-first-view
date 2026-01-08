<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\InstallmentController;
use App\Http\Controllers\DashboardController;

Route::middleware('auth:sanctum')->group(function () {
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::apiResource('/clients', ClientController::class);

    Route::apiResource('/products', ProductController::class);

    Route::apiResource('/sales', SaleController::class);

    Route::patch('/installments/{id}/pay', [InstallmentController::class, 'update']);

    Route::get('/dashboard', [DashboardController::class, 'index']);

});

