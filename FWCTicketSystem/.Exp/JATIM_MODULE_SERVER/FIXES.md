# Laporan error — FWCTicketSystem.zip

Dicek: `BACKEND/` (Laravel) dan `FRONTEND/` (React). Diverifikasi dengan `php -l`, build frontend, dan query SQL di MariaDB
(dump di-import, simulasi booking → expire → kuota kembali). Laravel milik kamu butuh PHP 8.4, sandbox hanya 8.3,
jadi aplikasinya sendiri belum bisa dijalankan end-to-end di sini.

## A. Backend — error fatal (aplikasi crash / fitur tidak jalan)
| # | File | Kesalahan | Akibat | Perbaikan |
|---|------|-----------|--------|-----------|
| 1 | `Services/BookingService.php` | operator `'=<'` (seharusnya `'<='`) | SQL error di **setiap request** karena middleware expiry terpasang di grup `api` & `web` | `<=` |
| 2 | `Controllers/WebhookController.php` | `Present:TZ` (kurang `:`) → dibaca sebagai named argument | error runtime saat bayar | `Present::TZ` |
| 3 | `WebhookController.php` | `response()->json()` ada **di dalam** closure transaksi, `$result` tidak pernah di-assign, method tidak `return` | webhook mengembalikan respons kosong | ditulis ulang: transaksi mengembalikan booking, lalu respons dibuat di luar |
| 4 | `WebhookController.php` | `exists:booking,booking_reference` (tabel salah) | validasi selalu error SQL | `exists:bookings,booking_reference` |
| 5 | `routes/api.php` | `[WebhookController::class, '']` (method kosong) | route webhook rusak | `'paid'` |
| 6 | `routes/api.php` | `LoanController` + `middleware('role:member')` + `RoleMiddleware` | sisa project perpustakaan; alias `role` tidak terdaftar | dihapus |
| 7 | `routes/web.php` | `[AdminController::class, '/login']` | login admin error "method tidak ada" | `'login'` |
| 8 | `Admin/AdminController.php` | `namespace App\Http\Controllers;` padahal file di folder `Admin/` | class tidak ketemu (PSR-4) | `namespace App\Http\Controllers\Admin;` |
| 9 | `AdminController::loginForm` | `Auth::check() & ...->is_admin` (operator bitwise, `Auth::user()` null untuk tamu) | halaman login crash untuk tamu | `Auth::check() && ...` |
| 10 | `AdminController::login` | `'id_admin' => 1` | admin tidak bisa login | `'is_admin' => 1` |
| 11 | `AdminController::dashboard` | `where('payment_status'. 'PAID')` (titik, bukan koma); variabel view `paidTicket` | query salah | koma; `paidTickets` |
| 12 | `models/FixtureTicket.php` | `stadiumSection()` → `belongsTo(Stadium::class)`; model `StadiumSection` tidak ada; `fillable` berisi `stadium_section` | nama & kapasitas section salah (diambil dari tabel stadiums) | model `StadiumSection` + relasi `stadium_section_id` |
| 13 | `models/Stadium.php` | tidak ada relasi `sections()` | halaman Stadiums error | `hasMany(StadiumSection::class)` |
| 14 | `models/Booking.php` | `fillable` memakai `payment_expire_at` (typo), tanpa `payment_method`; relasi `fixtureTicket()`/`user()` tidak ada | `payment_expired_at` tidak tersimpan → **booking tidak pernah expired**; `Present::booking` error | `$guarded = []` + relasi |
| 15 | `Support/Present.php` | `booking()` memanggil `self::fixtureTicket()` padahal method bernama `fixtureTickets` | error di GET /bookings | nama disamakan |
| 16 | `resources/views/admin/*` & `public/js/tailwindcss.js` | **tidak ada** (hanya `welcome.blade.php`) | semua halaman admin error "View not found" | dibuat dari template admin |

## B. Backend — tidak sesuai spesifikasi
| # | Kesalahan | Seharusnya |
|---|-----------|-----------|
| 17 | `POST /register` mengembalikan 200 | **201** |
| 18 | Pesan login `Login successfully` | `Logged in successfully` |
| 19 | 401: `Authentication Required` | `Authentication required` (case-sensitive) |
| 20 | 404 tanpa status code (jadi 200) | 404 |
| 21 | `GET /fixtures`: `Fixture retrieved successfully` | `Fixtures retrieved successfully` |
| 22 | `booking_reference` memakai `Ymd` → `BK-20261206-0001` | `ymd` → `BK-261206-0001` |
| 23 | `config/app.php` `timezone = Asia/Jakarta` sementara `Present` menganggap data UTC | timestamp tersimpan Jakarta lalu dikonversi +7 lagi (salah 7 jam); diganti `UTC` |
| 24 | Koneksi MySQL tidak dikunci ke UTC | `AppServiceProvider` set `timezone +00:00` |
| 25 | `password` pakai `unique:users,password` | aturan dibuang (salah ketik di soal) |
| 26 | Model reference (Fixture, Team, dll.) timestamps aktif padahal tabel tak punya `created_at/updated_at` | `$timestamps = false` |
| 27 | `ERR422 errors`: titik di akhir pesan | dibuang |

## C. Sisa project lain yang dibersihkan
`Loan`, `LoanItems`, `Book`, `Category`, `Admin`, `AwayTeam`, `Webhook` (model), `BookController`, `LoanController`,
`RoleMiddleware`, `LoanPolicy`, CRUD stub kosong (`store/update/destroy`), kolom `role` & relasi `loan()` di `User`.

## D. Frontend — belum ada sama sekali
`FRONTEND/` masih template bawaan Vite ("Get started", tombol counter). Tidak ada: router, 7 halaman soal, pemanggilan API,
template HTML/Tailwind soal, `data-testid`, proteksi route, countdown pending, format tanggal/mata uang.
Juga: `package.json` memuat `chart.js`, `react-chartjs-2`, `axios` yang tidak dipakai; `vite.config.js` memakai opsi `devtools`
(khusus rolldown-vite) yang akan error di Vite biasa; judul halaman masih `frontend3111`.
→ Diganti frontend lengkap (React + Vite + react-router): `/`, `/login`, `/register`, `/fixture/:id`,
`/fixture/:id/book`, `/my-bookings`, `/my-bookings/:id`.

## E. Struktur pengumpulan
Zip kamu: `FRONTEND/`, `BACKEND/`, `Soal/`, `.Exp/`. Soal minta `XX_MODULE_SERVER/{backend,frontend,database}` dengan
`db-dump.sql` + `db-diagram.pdf`, tanpa `vendor/` dan `node_modules/`. Sudah disesuaikan.
Migration default tidak dijalankan — tabel domain datang dari `db-dump.sql` (users migration ditambah `is_admin` agar konsisten).
