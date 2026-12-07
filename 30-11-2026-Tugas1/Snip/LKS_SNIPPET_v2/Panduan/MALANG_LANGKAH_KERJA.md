# CARA MEMBUAT BACKEND — SOAL MALANG (Provider Performance)

Urutan ini sengaja disusun supaya tiap langkah bisa dites sebelum lanjut.
Setiap snippet punya file sendiri di folder yang namanya sama dengan folder Laravel-nya.

## 0. Baca dulu — 4 jebakan yang bikin macet
1. **Dump `db.sql` sudah berisi tabel + tabel `migrations` dengan nama sendiri.**
   Jangan jalankan `php artisan migrate` biasa (migrasi bawaan Laravel akan mencoba membuat
   ulang `users` dan gagal "table already exists").
2. **Dump tidak punya tabel `sessions` dan `cache`.** Di `.env` set
   `SESSION_DRIVER=file` dan `CACHE_STORE=file`, kalau tidak bisa error saat request.
3. **Tabel `users` belum punya kolom `role`.** Harus ditambah (langkah 4) dan ikut terekspor ke dump akhir.
4. **Rumus skor tidak ada di soal.** Tanyakan ke panitia. Sementara pakai asumsi di
   `Services/MALANG_ProviderScoreService.php` (konstanta di atas file).

## 1. Buat project
```
mkdir XX_MODULE_SERVER && cd XX_MODULE_SERVER       # XX = nomor komputer
composer create-project laravel/laravel backend      # pakai versi sesuai soal / mesin lomba
mkdir frontend database
cp /lokasi/db.sql database/db.sql                    # dump bawaan soal (nanti diganti db-dump.sql)
cd backend
```

## 2. Atur `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_db
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
```
Lalu: `php artisan config:clear`

## 3. Buat database dan import dump
```
mysql -u root -e "CREATE DATABASE nama_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root nama_db < ../database/db.sql
```
(atau phpMyAdmin -> Import)

## 4. Tambah kolom `role`  — pakai SQL (opsi tercepat)
```sql
ALTER TABLE users ADD COLUMN role VARCHAR(5) NOT NULL DEFAULT 'user' AFTER password;
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```
Cek: `SELECT id, email, role FROM users;`  -> admin, user, user.
(Opsi migration ada di `Migrations/MALANG_add_role_to_users.php`.)

## 5. Pasang Sanctum
```
php artisan install:api
```
- Kalau ditanya "run migrations?" jawab **No** (tabel `personal_access_tokens` sudah ada di dump).
- Command ini membuat `routes/api.php`. Isinya nanti ditimpa (langkah 9).

## 6. Buat file-file (urutan ini)
```
php artisan make:model Provider
php artisan make:model Activity
php artisan make:model Rating
php artisan make:model Issue
php artisan make:middleware RoleMiddleware
php artisan make:controller AuthController
php artisan make:controller ProviderController
php artisan make:controller AnalyticsController
php artisan make:controller SummaryController
mkdir app/Services          # lalu buat ProviderScoreService.php manual
```
Isi tiap file dari snippet (isi class saja; `namespace`/`use` ambil dari `Use-Namespace/MALANG_use.php`):

| File project | Snippet |
|---|---|
| app/Models/User.php (timpa) | Models/MALANG_User.php |
| app/Models/Provider.php | Models/MALANG_Provider.php |
| app/Models/Activity.php | Models/MALANG_Activity.php |
| app/Models/Rating.php | Models/MALANG_Rating.php |
| app/Models/Issue.php | Models/MALANG_Issue.php |
| app/Services/ProviderScoreService.php | Services/MALANG_ProviderScoreService.php |
| app/Http/Middleware/RoleMiddleware.php | Middleware/MALANG_RoleMiddleware.php |
| app/Http/Controllers/AuthController.php | Controllers/MALANG_AuthController.php |
| app/Http/Controllers/ProviderController.php | Controllers/MALANG_ProviderController.php |
| app/Http/Controllers/AnalyticsController.php | Controllers/MALANG_AnalyticsController.php |
| app/Http/Controllers/SummaryController.php | Controllers/MALANG_SummaryController.php |

## 7. Pasang handler error + alias middleware
`bootstrap/app.php` <- `Bootstrap/MALANG_app.php`
(pesan: 422 "Validation error", 401 "Unauthenticated", 404 "Resource not found")

## 8. Pasang routes
`routes/api.php` <- `Routes/MALANG_api.php`
Cek: `php artisan route:list --path=api` -> harus muncul 9 route.

## 9. Jalankan dan tes
```
php artisan serve
```
Tes pakai Postman collection dari soal (isi variabel `host` = `http://127.0.0.1:8000`),
atau lihat `Panduan/MALANG_TES.md` untuk curl.
Urutan tes: login -> providers -> scores/ranking/problematic -> summary -> logout.

## 10. Export database (WAJIB ulang — skema sudah berubah karena kolom role)
```
mysqldump -u root nama_db > ../database/db-dump.sql
```
Lalu buat `db-diagram.pdf` (phpMyAdmin -> Designer -> Export PDF, atau Workbench).
Hapus `database/db.sql` bawaan supaya tidak membingungkan.

## 11. Bersih-bersih lalu zip
```
rm -rf backend/vendor frontend/node_modules
rm -f  backend/storage/logs/*.log
```
Struktur akhir:
```
XX_MODULE_SERVER/
├── backend/
├── frontend/
└── database/
    ├── db-dump.sql
    └── db-diagram.pdf
```
