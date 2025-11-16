<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\Auth\VerificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\JsonMiddleware;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware([JsonMiddleware::class])->group(function () {
    Route::post('login', [LoginController::class, 'login']);
    Route::post('register', [RegisterController::class, 'register']);

    Route::post('verify', [VerificationController::class, 'verifyOtp']);
    Route::post('resend', [VerificationController::class, 'resendOtp']);

    Route::post('forgot_password', [ResetPasswordController::class, 'forgotPassword']);
    Route::post('reset_password', [ResetPasswordController::class, 'resetPassword']);




    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [LoginController::class, 'logout']);


    });
});
