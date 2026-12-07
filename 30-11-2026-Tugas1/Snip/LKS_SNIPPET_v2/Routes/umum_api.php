// routes/api.php  -- use: lihat 01 [routes/api.php]
// (otomatis berprefix /api)

// ---- publik
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// ---- butuh token Bearer
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // resource CRUD lengkap (index, store, show, update, destroy)
    Route::apiResource('items', ItemController::class);

    // route manual
    Route::get('/items',        [ItemController::class, 'index']);
    Route::get('/items/{item}', [ItemController::class, 'show']);   // {item} -> implicit model binding
    Route::post('/items',       [ItemController::class, 'store']);

    // nested
    Route::get ('/items/{item}/comments', [CommentController::class, 'index']);
    Route::post('/items/{item}/comments', [CommentController::class, 'store']);
});

// CATATAN: nama parameter route HARUS sama dengan nama variabel di method
//   Route '/items/{item}'  ->  public function show(Item $item)
