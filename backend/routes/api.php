<?php

use App\Http\Controllers\Api\UploadController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Upload routes (public for demo - add auth in production)
Route::prefix('uploads')->group(function () {
    Route::post('/', [UploadController::class, 'upload']);
    Route::get('/', [UploadController::class, 'index']);
    Route::get('/{upload}', [UploadController::class, 'show']);
    Route::post('/{upload}/approve', [UploadController::class, 'approve']);
    Route::delete('/{upload}', [UploadController::class, 'destroy']);
});
