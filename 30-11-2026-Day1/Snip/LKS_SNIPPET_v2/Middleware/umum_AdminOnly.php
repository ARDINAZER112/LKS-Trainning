// php artisan make:middleware AdminOnly   -- use: lihat 01 [Middleware]
// daftarkan alias 'admin' di bootstrap/app.php (file 02)

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || (int) $user->is_admin !== 1) {
            if ($request->is('api/*')) {
                return response()->json(['status' => 'error', 'message' => 'Forbidden'], 403);
            }
            abort(403);
        }

        return $next($request);
    }
}

// ---- varian: cek role
// if (! $user || ! in_array($user->role, ['validator', 'auditor'])) { abort(403); }
//
// ---- pakai di route:
// Route::middleware(['auth', 'admin'])->group(function () { ... });
// Route::middleware('auth:sanctum', 'admin')->get('/api/xxx', ...);
