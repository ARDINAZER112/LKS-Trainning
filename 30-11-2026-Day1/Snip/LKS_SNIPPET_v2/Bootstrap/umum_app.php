<?php
// bootstrap/app.php  (Laravel 11)  -- use: lihat 01 [bootstrap/app.php]

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // alias middleware -> dipakai di route: ->middleware('admin')
        $middleware->alias([
            'admin' => AdminOnly::class,
        ]);

        // guest (web) diarahkan ke route bernama 'login'
        $middleware->redirectGuestsTo(fn(Request $request) => route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions) {

        // /api/* selalu JSON walau header Accept tidak dikirim
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson()
        );

        // 422
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid request data',
                    'errors' => $e->errors(),
                ], 422);
            }
        });

        // 401
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Authentication required',
                ], 401);
            }
        });

        // 404
        $exceptions->render(function (ModelNotFoundException|NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Resource not found',
                ], 404);
            }
        });
    })->create();
