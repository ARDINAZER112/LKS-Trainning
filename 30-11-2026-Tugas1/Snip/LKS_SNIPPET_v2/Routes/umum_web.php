// routes/web.php  -- use: lihat 01 [routes/web.php]

Route::redirect('/', '/login');

// guest only
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthWebController::class, 'showLogin'])->name('login');   // nama 'login' wajib
    Route::post('/login', [AuthWebController::class, 'login'])->name('login.post');
});

// harus login + is_admin = 1
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');

    Route::get('/dashboard',  [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/vacancies',  [VacancyWebController::class, 'index'])->name('vacancies');
    Route::get('/regionals',  [RegionalWebController::class, 'index'])->name('regionals');

    Route::get('/validations',                  [ValidationWebController::class, 'index'])->name('validations');
    Route::put('/validations/{validation}',     [ValidationWebController::class, 'update'])->name('validations.update');
});
