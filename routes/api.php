<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Public\TestParameterController;
use App\Http\Controllers\Api\Public\JobOrderController;
use App\Http\Controllers\Api\Staff\JobOrderController as StaffJobOrderController;
use App\Http\Controllers\Api\Staff\JobOrderItemController as StaffJobOrderItemController;
use App\Http\Controllers\Api\Staff\TestParameterController as StaffTestParameterController;
use App\Http\Controllers\Api\Staff\UserController as StaffUserController;


Route::get('/', function () {
    return response()->json([
        "app_name" => config('app.name'),
        "app_env" => config('app.env')
    ]);
});

Route::get('/test-parameters', [TestParameterController::class, 'index']);
Route::post('/job-orders', [JobOrderController::class, 'store']);

Route::middleware('auth:sanctum')->prefix('staff')->group(function () {
    Route::get('/job-orders', [StaffJobOrderController::class, 'index']);
    Route::get('/job-orders/{id}', [StaffJobOrderController::class, 'show']);
    Route::patch('/job-orders/{id}/accept', [StaffJobOrderController::class, 'accept']);
    Route::patch('/job-orders/{id}/reject', [StaffJobOrderController::class, 'reject']);
    Route::patch('/job-orders/{id}/retrieve', [StaffJobOrderController::class, 'retrieve']);

    Route::get('/job-order-items', [StaffJobOrderItemController::class, 'index']);
    Route::patch('/job-order-items/{id}/receive', [StaffJobOrderItemController::class, 'receive']);
    Route::patch('/job-order-items/{id}/reject', [StaffJobOrderItemController::class, 'reject']);
    Route::patch('/job-order-items/{id}/start', [StaffJobOrderItemController::class, 'start']);
    Route::patch('/job-order-items/{id}/complete', [StaffJobOrderItemController::class, 'complete']);
    Route::patch('/job-order-items/{id}/release', [StaffJobOrderItemController::class, 'release']);

    Route::apiResource('test-parameters', StaffTestParameterController::class);
    Route::apiResource('users', StaffUserController::class);
});