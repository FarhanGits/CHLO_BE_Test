<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProcurementOrderController;
use App\Http\Controllers\RequestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function () {
    return response()->json([
        'message' => "Welcome"
    ], 200);
});

Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/requests', [RequestController::class, 'index'])->name('index');
    Route::post('/requests', [RequestController::class, 'create'])->name('create');
    Route::post('/requests/{id}/verify', [RequestController::class, 'verify'])->name('verify');
    
    Route::post('/requests/{id}/approve', [ApprovalController::class, 'approve'])->name('approve');
    Route::post('/requests/{id}/reject', [ApprovalController::class, 'reject'])->name('reject');
    
    Route::post('/requests/{id}/check_stock', [RequestController::class, 'check_stock'])->name('check');
    
    Route::post('/requests/{id}/procure', [ProcurementOrderController::class, 'procure'])->name('procure');
});