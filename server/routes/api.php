<?php

use GuzzleHttp\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\AuthController;

Route::prefix('v1')->group(function(){ // prefix() => memberikan URL ke seluruh route yang ada di group
    // Health check untuk memastikan API aktif di balik Nginx
    Route::get('/health', function(){
        return response()->json([
            'success' => true,
            'message' => 'Portofolio CMS API v1 is running.'
        ]);
    });

    // ADMIN AUTH & PROTECTED ROUTES
    Route::prefix('admin')->group(function(){
        // Endpoint Login (tanpa auth, tapi wajib rate limit)
        Route::post('/login', [AuthController::class, 'login'])
            ->Middleware('throttle:admin-login'); // ->menghubungkan ke rate limiter yang dibuat.

        // Semua endpoint di dalam grup ini WAJIB membawa Bearer Token yang valid
        Route::middleware('auth:sanctum')->group(function(){
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });
});
