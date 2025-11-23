<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\UploadController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamAdminController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/dashboard', [DashboardController::class, '__invoke']);

    Route::post('/upload-parts', [UploadController::class, 'systemWideParts']);

    Route::get('/download-parts', [DownloadController::class, 'systemWideParts']);

    Route::post('/assign-parts', [TeamAdminController::class, 'assignParts']);

    Route::post('/upload-pricing', [TeamAdminController::class, 'updatePartPricing']);

    Route::get('/download-pricing', [TeamAdminController::class, 'downloadTeamPrice']);
});

Route::get('/download/{filename}', [DownloadController::class, 'downloadFile']);


