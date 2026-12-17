<?php

use App\Http\Middleware\EnsureAdmin;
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
        $middleware->alias(['admin' => EnsureAdmin::class]);

        // Admin dashboard (session): tamu diarahkan ke /login, admin yang sudah login ke /dashboard
        $middleware->redirectGuestsTo(fn (Request $request) => route('login'));
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Semua endpoint /api/* selalu membalas JSON
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $e) => $request->is('api/*') || $request->expectsJson()
        );

        // ERR422
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                // Contoh di soal: "The name field is required" (tanpa titik di akhir)
                $errors = [];
                foreach ($e->errors() as $field => $messages) {
                    $errors[$field] = array_map(fn ($m) => rtrim($m, '.'), $messages);
                }

                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid request data',
                    'errors' => $errors,
                ], 422);
            }
        });

        // ERR401
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Authentication required',
                ], 401);
            }
        });

        // 404 (route / model tidak ditemukan)
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Resource not found',
                ], 404);
            }
        });
    })->create();
