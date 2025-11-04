<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\FlareClient\Api;
use App\Http\Controllers\API\{
    AuthController,
    CategoriesController,
    CustomerController,
    HomeController,
    MenuController,
    OrderController,
    PaymentController,
    ReportsController,
    TableController,
};

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::middleware('json')->group(function () {
    Route::get('/', [HomeController::class, 'index']);

    //Menu Management
    Route::apiResource('/menu', MenuController::class);
    Route::post('/menu/update/{id}', [MenuController::class, 'update']);
    
    //Categories Management
    Route::apiResource('/categories', CategoriesController::class);

    //Table Management
    Route::apiResource('/tables', TableController::class);

    //Customer Management
    Route::apiResource('/customers', CustomerController::class);

    //Order Management
    Route::apiResource('/orders', OrderController::class);

    //Payment Management
    Route::apiResource('/payments', PaymentController::class);

    //Report Management
    Route::apiResource('/reports', ReportsController::class);


});
