<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
        $exceptions->shouldRenderJsonWhen(function (Request $requset, Throwable $e){
            return $requset->is('api/*') || $requset->expectsJson();
        });

        $exceptions->render(function (ValidationException $e, Request $request){
            if($request->is('api/*')){
                return response()->json([
                    'success' => false,
                    'message' => 'The data sent is not valid.',
                    'errors' => $e->errors()
                ], 422); // Data yang dikirim gagal validasi.
            }
        });

        $exceptions->render(function (AuthenticationException $e, Request $request){
            if($request->is('api/*')){
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated. Please log in first.',
                ], 401); // Belum login atau autentikasi tidak valid.
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request){
            if($request->is('api/*')){
                return response()->json([
                    'success' => false,
                    'message' => 'Resource or endpoint not found.',
                ], 404); // Data, halaman, atau endpoint tidak ditemukan.
            }
        });

        $exceptions->render(function (ThrottleRequestsException $e, Request $request){
            if($request->is('api/*')){
                return response()->json([
                    'success' => false,
                    'message' => 'Too many attempts. Please try again in a little while.',
                ], 429); // Terlalu banyak request dalam waktu singkat (rate limit).
            }
        });
    })->create();
