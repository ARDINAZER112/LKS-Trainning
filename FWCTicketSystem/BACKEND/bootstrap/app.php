<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['admin' => \App\Http\Middleware\EnsureAdmin::class]);
        $middleware->api(prepend:[\App\Http\Middleware\ForceJson::class]);
        $middleware->appendToGroup('api', \App\Http\Middleware\ExpirePendingBookings::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\ExpirePendingBookings::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // ERR401
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message'=> 'Authentication Required'
                    ], 401);
            }
        });

        // ERR422
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                $errors = [];
                foreach ($e->errors() as $field => $message) {
                    $errors[$field] = array_map(fn ($m) => rtrim($m,'.'), $message);
                }
                return response()->json([
                    'status'=> 'error',
                    'message'=> 'Invalid request data',
                    'errors'=> $errors
                    ],422);
            }
        });

        // ERR404 - NotFound
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status'=> 'error',
                    'message'=> 'Resource not found',
                ]);
            }
        });
    })->create();
