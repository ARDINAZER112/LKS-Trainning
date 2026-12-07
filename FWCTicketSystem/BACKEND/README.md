# Backend — FWC Ticketing (Laravel + Sanctum)

```bash
composer install
cp .env.example .env && php artisan key:generate
# buat database `fwc_ticketing_system` lalu import ../database/db-dump.sql
php artisan serve --port=9000
```
**Jangan** menjalankan `php artisan migrate` — tabel domain (fixtures, bookings, dst.) berasal dari `db-dump.sql`.
Admin: http://localhost:9000/login (`admin@webtech.id`) · API: http://localhost:9000/api
