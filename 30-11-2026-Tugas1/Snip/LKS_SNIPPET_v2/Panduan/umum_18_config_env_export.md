# CONFIG, .ENV, EXPORT

## .env
```
APP_NAME=Kopdes
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE=UTC            # created_at/updated_at ISO "Z" -> biarkan UTC
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_db
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database     # atau file
```
Setelah ubah .env:  `php artisan config:clear`

## config/app.php
```php
'timezone' => env('APP_TIMEZONE', 'UTC'),
```
Soal sering minta kolom waktu (selain created/updated) memakai Asia/Jakarta:
- Biarkan DB menyimpan apa adanya, tampilkan pakai `Carbon::parse($x, 'Asia/Jakarta')`
- Atau simpan dengan `now('Asia/Jakarta')`

## CORS (kalau frontend beda port)
```
php artisan config:publish cors
```
config/cors.php:
```php
'paths' => ['api/*'],
'allowed_methods' => ['*'],
'allowed_origins' => ['*'],
'allowed_headers' => ['*'],
```

## Sanctum (Laravel 11)
```
php artisan install:api      # install sanctum + routes/api.php + migrasi token
php artisan migrate
```
Model User: `use HasApiTokens;`
Postman: Authorization -> Bearer Token -> tempel token hasil login

## Export database (wajib di submission)
```
# MySQL / MariaDB (XAMPP)
mysqldump -u root -p nama_db > database/db-dump.sql
# kalau mysqldump tidak ada di PATH (XAMPP Windows):
C:\xampp\mysql\bin\mysqldump.exe -u root nama_db > database\db-dump.sql
```
Atau lewat phpMyAdmin: Export -> Quick -> SQL.

## Diagram database (db-diagram.pdf)
- phpMyAdmin -> Designer -> atur tata letak -> Export -> PDF
- atau MySQL Workbench: Database -> Reverse Engineer -> File -> Export -> PDF
- atau dbdiagram.io / draw.io, lalu Export PDF

## Bersih-bersih sebelum zip
```
rm -rf backend/vendor frontend/node_modules
rm -f  backend/storage/logs/*.log
rm -f  backend/database/database.sqlite
```
Cek nama folder: JATIM_MODULE_SERVER (huruf besar, sesuai soal).

## Checklist cepat sebelum kumpul
- [ ] Semua route sesuai path soal persis (/login, /dashboard, dst.)
- [ ] ERR401 / ERR422 sesuai format soal (kunci: status, message, errors)
- [ ] Urutan data sesuai soal (orderBy id / created_at / province,district)
- [ ] Key JSON persis ejaan spesifikasi (user bukan use, born_date bukan bord_date)
- [ ] Tidak ada update($request->all()) di endpoint GET
- [ ] Tidak ada data-testid yang diubah di template
- [ ] db-dump.sql + db-diagram.pdf ada di database/
- [ ] vendor/ dan node_modules/ sudah dihapus
