# STRUKTUR UMUM LKS WEB TECH (LARAVEL)

## 1. Struktur submission (hampir selalu sama tiap tingkat)
```
XX_MODULE_SERVER/            <- XX = nama provinsi, mis. JATIM_MODULE_SERVER
├── backend/                 <- project Laravel (HAPUS vendor/ sebelum zip)
├── frontend/                <- React/Vue (HAPUS node_modules/) -- kalau soal ada frontend
└── database/
    ├── db-dump.sql
    └── db-diagram.pdf
```
Hapus sebelum zip: vendor/, node_modules/, storage/logs/*.log, .env (kalau diminta), database.sqlite

## 2. Struktur folder Laravel 11 (yang sering disentuh)
```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/        <- AuthController, XxxController
│   │   ├── Middleware/         <- AdminOnly.php
│   │   ├── Requests/           <- FormRequest (opsional)
│   │   └── Resources/          <- API Resource (opsional)
│   ├── Models/                 <- User, Xxx (PascalCase!)
│   └── Traits/                 <- ApiResponse (opsional)
├── bootstrap/app.php           <- alias middleware + handler exception (L11)
├── config/                     <- cors.php, app.php (timezone)
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/            <- blade untuk dashboard admin
│   ├── layouts/app.blade.php
│   ├── auth/login.blade.php
│   └── ...
├── routes/
│   ├── api.php                 <- (L11: php artisan install:api)
│   └── web.php
└── .env
```

## 3. Urutan kerja yang aman
1. `composer create-project laravel/laravel backend "11.*"`
2. `.env` -> DB_DATABASE dst, `APP_TIMEZONE=UTC` (lihat 18)
3. Import `db-dump.sql` (kalau disediakan) ATAU buat migration + seeder
4. `php artisan install:api`  (Sanctum + routes/api.php + migration token)
   -> pastikan `use HasApiTokens` di model User
5. Buat Model (PascalCase) + relasi
6. Pasang handler 401/422/404 di bootstrap/app.php (file 02)
7. Routes api -> Controller -> tes Postman
8. Dashboard admin: routes web, middleware admin, blade
9. Export db-dump.sql + db-diagram.pdf
10. Bersihkan, zip

## 4. Command yang dipakai terus
```
php artisan make:model Xxx -m          # model + migration
php artisan make:model Xxx -mfs        # + factory + seeder
php artisan make:controller XxxController
php artisan make:controller XxxController --api
php artisan make:request StoreXxxRequest
php artisan make:middleware AdminOnly
php artisan make:resource XxxResource
php artisan migrate
php artisan migrate:fresh --seed
php artisan route:list --path=api
php artisan config:clear && php artisan cache:clear && php artisan route:clear
php artisan serve
```
