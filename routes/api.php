<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentWebhookController;

use App\Http\Middleware\RoleMiddleware;

use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/register',[AuthController:: class, 'register']);
Route::post('/login',[AuthController:: class, 'login']);


Route::middleware([
    'auth:sanctum',
    RoleMiddleware::class
    
    ])
    ->prefix('admin')
    ->group(function () {

        Route::get('/products', [ProductController::class, 'index']);
        Route::post('/create-product', [ProductController::class, 'createProduct']);
        Route::get('/products/{id}', [ProductController::class, 'show']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
        Route::patch('/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);

        Route::get('/reports/top-selling-products', [
        ReportController::class,
        'topSellingProducts'
    ]);


    });

    Route::middleware('auth:sanctum')->group(function () {
    Route::get('/products', [ProductController::class, 'productList']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/order-create', [OrderController::class, 'create']);
});


Route::post('/webhooks/payment', [
    PaymentWebhookController::class,
    'handle'
]);