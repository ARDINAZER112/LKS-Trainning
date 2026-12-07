# JATIM_MODULE_SERVER — FWC Ticketing System

```
JATIM_MODULE_SERVER/
├── backend/    Laravel 11 + Sanctum (REST API + Admin Blade)   → bash setup.sh
├── frontend/   React + Vite (Customer Ticket Booking Platform) → npm install && npm run dev
└── database/   db-dump.sql, db-diagram.pdf
```

## Jalankan
1. **Backend** (butuh PHP 8.2+, Composer, MySQL):
   ```bash
   cd backend && bash setup.sh && php artisan serve --port=9000
   ```
   Admin: http://localhost:9000/login — `admin@webtech.id` · API: http://localhost:9000/api
2. **Frontend**:
   ```bash
   cd frontend && npm install && npm run dev      # http://localhost:5173
   ```
   URL API ada di `frontend/.env` (`VITE_API_URL`, default `http://localhost:9000/api`).

## Hal-hal di soal yang perlu diwaspadai (sudah ditangani)
| Temuan | Penanganan |
|---|---|
| Dump DB menyimpan waktu **UTC** (fixture 1 = `06:00`), contoh API & template admin menampilkan **13:00** (Jakarta) | `Present::jakarta()` menambah +7 jam untuk `match_datetime`, `payment_expired_at`, `payment_paid_at`; koneksi MySQL dipaksa `+00:00` |
| Contoh ERR422 `"errors": [ "name": [...] ]` bukan JSON valid | `errors` dikirim sebagai **object** `{ "name": ["..."] }` |
| Pesan validasi di contoh tanpa titik (`The name field is required`) | Titik di akhir pesan Laravel dibuang |
| Register: `password (required, unique)` | `unique` pada password dianggap salah ketik, tidak diterapkan |
| Contoh `BKK-260721-0001` vs aturan `BK-YYMMDD-XXXX` | Memakai `BK-…` sesuai aturan |
| Webhook tertulis "if unauthenticated → ERR401" padahal dipanggil simulator | Webhook tanpa token |
| Utils media `formatDateDisplay/formatCurrency` default `id-ID` (bulan "Juli", `USD 1.000`) | Dipakai dengan locale `en-US` agar sama dengan template (`July`, `USD 1,000`) |
| `bookings.quantity` bertipe `tinyint` (maks 255) | Diubah ke `int unsigned` di dump; kuota dicek dulu → 409 |
| Template admin fixtures tidak punya kolom **Status**, spek memintanya | Kolom Status ditambahkan (Upcoming / Ongoing = 2 jam sejak kickoff / Finished) |
| Tidak ada payment simulator di Media Files | Tombol "Pay now (payment simulator)" di halaman booking memanggil webhook |
| Urutan `GET /bookings` tidak disebut | id ascending (sesuai contoh); halaman My Bookings mengurutkan terbaru di atas |
