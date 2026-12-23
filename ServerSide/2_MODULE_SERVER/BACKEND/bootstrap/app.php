<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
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
        $exceptions->shouldRenderJsonWhen(fn ($request) => $request->is('api/*'));
        $exceptions->render(fn (AuthenticationException $e) => response()->json([
            'status' => 'error',
            'message'=> 'Unauthenticated',
        ], 401));
        $exceptions->render(fn (NotFoundHttpException $e) => response()->json([
            'status' => 'error',
            'message'=> 'Resource not found',
        ], 404));
        $exceptions->render(fn (ValidationException $e) => response()->json([
            'status' => 'error',
            'message'=> 'Validation error',
            'error' => $e->errors()
        ], 422));
    })->create();
