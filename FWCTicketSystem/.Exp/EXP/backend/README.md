# Backend — FWC Ticketing (Laravel 11 + Sanctum)

Folder ini berisi **file kustom** project. `setup.sh` melengkapinya dengan skeleton Laravel
(`composer create-project`) tanpa menimpa file di sini, lalu `composer require laravel/sanctum`,
membuat `.env`, dan mengimpor `../database/db-dump.sql`.

```bash
cd backend
bash setup.sh
php artisan serve --port=9000
```

Opsional (pembersihan tiap detik, selain expiry lazy di middleware):
`php artisan schedule:work`

## Catatan penting
- **Timezone**: dump menyimpan semua waktu dalam **UTC** (mis. fixture 1 = `06:00:00`), tetapi contoh respons soal
  memakai **Asia/Jakarta** (`13:00:00`). `App\Support\Present` mengonversi UTC → Jakarta untuk `match_datetime`,
  `payment_expired_at`, `payment_paid_at`. `created_at` tetap ISO `…Z`.
- **Expiry 30 detik**: `ExpirePendingBookings` (middleware di grup `api` & `web`) mengubah PENDING yang lewat batas
  menjadi EXPIRED dan mengembalikan kuota sebelum request diproses.
- **Pesan validasi** dibuat tanpa titik di akhir (`The name field is required`) sesuai ERR422; `errors` berupa object.
- Webhook `/api/webhook/payment/paid` tanpa token (dipanggil payment gateway simulator).
- Admin: `/login`, `/dashboard`, `/fixtures`, `/stadiums`, `/teams` (session, hanya `is_admin = 1`).
