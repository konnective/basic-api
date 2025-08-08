<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('/greet', function () {
        return 'Hello World';
    });
    Route::post('/logout', [AuthController::class, 'logout']); // Add this line
});


Route::prefix('password')->group(function () {
    // Send password reset link
    Route::post('/reset-link', [PasswordResetController::class, 'sendResetLinkToUser'])
         ->middleware('throttle:5,1'); // Limit to 5 requests per minute

    // Reset password with token
    Route::post('/reset', [PasswordResetController::class, 'resetPassword'])
         ->middleware('throttle:5,1');

    // Validate reset token (optional endpoint)
    Route::post('/validate-token', [PasswordResetController::class, 'validateToken'])
         ->middleware('throttle:10,1');
});


Route::fallback(function(){
    return response()->json([
        'success' => false,
        'message' => 'API endpoint not found',
        'error' => 'Route Not Found',
        'status_code' => 404
    ], 404);
});
