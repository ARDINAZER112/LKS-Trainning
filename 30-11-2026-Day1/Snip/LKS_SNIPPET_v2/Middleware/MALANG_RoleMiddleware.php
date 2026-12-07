// app/Http/Middleware/RoleMiddleware.php   -- use: lihat Use-Namespace/MALANG_use.php [Middleware]
// daftarkan alias 'role' di bootstrap/app.php (Bootstrap/MALANG_app.php)
// pakai di route:  ->middleware('role:admin')   atau  ->middleware('role:admin,user')

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Forbidden',        // soal tidak mendefinisikan 403 -> ini keputusan kita
            ], 403);
        }

        return $next($request);
    }
}
