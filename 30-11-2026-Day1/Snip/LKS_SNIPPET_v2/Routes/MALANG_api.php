// routes/api.php   -- use: lihat Use-Namespace/MALANG_use.php [routes/api.php]

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // ---- admin & user  (route statis DULU sebelum route ber-{provider}) ----
    Route::get('/providers/scores',      [AnalyticsController::class, 'scores']);
    Route::get('/providers/ranking',     [AnalyticsController::class, 'ranking']);
    Route::get('/providers/problematic', [AnalyticsController::class, 'problematic']);
    Route::get('/summary',               [SummaryController::class, 'index']);

    // ---- admin saja ----
    Route::middleware('role:admin')->group(function () {
        Route::get('/providers',              [ProviderController::class, 'index']);
        Route::post('/providers',             [ProviderController::class, 'store']);
        Route::put('/providers/{provider}',   [ProviderController::class, 'update']);
        Route::delete('/providers/{provider}',[ProviderController::class, 'destroy']);
    });
});
// {provider} harus sama dengan nama variabel di method: update(Request $r, Provider $provider)
