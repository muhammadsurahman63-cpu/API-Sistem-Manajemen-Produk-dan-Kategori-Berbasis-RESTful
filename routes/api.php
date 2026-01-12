<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\LogController;

/*
|--------------------------------------------------------------------------
| AUTH (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| AUTH + JWT PROTECTED
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => 'jwt.auth'], function () {

    // AUTH
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']); // aktifkan jika method ada

    /*
    |--------------------------------------------------------------------------
    | CATEGORY
    |--------------------------------------------------------------------------
    */
    Route::prefix('category')->group(function () {
        Route::get('', [CategoryController::class, 'index']);
        Route::post('', [CategoryController::class, 'create']);
        Route::get('{id}', [CategoryController::class, 'detail']);
        Route::put('{id}', [CategoryController::class, 'update']);
        Route::patch('{id}', [CategoryController::class, 'patch']);
        Route::delete('{id}', [CategoryController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | BRAND
    |--------------------------------------------------------------------------
    */
    Route::prefix('brand')->group(function () {
        Route::get('', [BrandController::class, 'index']);
        Route::post('', [BrandController::class, 'create']);
        Route::get('{id}', [BrandController::class, 'detail']);
        Route::put('{id}', [BrandController::class, 'update']);
        Route::delete('{id}', [BrandController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | SUPPLIER
    |--------------------------------------------------------------------------
    */
    Route::prefix('supplier')->group(function () {
        Route::get('', [SupplierController::class, 'index']);
        Route::post('', [SupplierController::class, 'create']);
        Route::get('{id}', [SupplierController::class, 'detail']);
        Route::put('{id}', [SupplierController::class, 'update']);
        Route::delete('{id}', [SupplierController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | PRODUCT
    |--------------------------------------------------------------------------
    */
    Route::prefix('product')->group(function () {
        Route::get('', [ProductController::class, 'index']);
        Route::post('', [ProductController::class, 'create']);
        Route::get('{id}', [ProductController::class, 'detail']);
        Route::put('{id}', [ProductController::class, 'update']);
        Route::patch('{id}', [ProductController::class, 'patch']);
        Route::delete('{id}', [ProductController::class, 'delete']);
    });

    /*
    |--------------------------------------------------------------------------
    | LOG ACTIVITY
    |--------------------------------------------------------------------------
    */
    Route::prefix('log')->group(function () {
        Route::get('', [LogController::class, 'index']);
        Route::get('{id}', [LogController::class, 'detail']);
    });

});
