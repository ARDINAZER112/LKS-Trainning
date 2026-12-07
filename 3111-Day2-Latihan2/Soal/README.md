# BookNest - Paket Media Latihan LKS Kabupaten (Backend)

| File | Fungsi |
|---|---|
| `db-dump.sql` | Skema + data awal (3 user, 4 kategori, 10 buku, 5 pinjaman) |
| `BookNest.postman_collection.json` | 50 request + tes otomatis (status code, stok, slug, denda, dll) |
| `BookNest.postman_environment.json` | Environment `BookNest Local` (`base_url`) |

## 1. Pasang database

1. Nyalakan MySQL di XAMPP, buka phpMyAdmin -> tab **Import** -> pilih `db-dump.sql` (otomatis membuat database `booknest`).
2. Laravel `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=booknest
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```
   Tiga baris terakhir penting: default Laravel 11 memakai driver `database`, padahal tabel `sessions`/`cache`/`jobs` tidak ada di dump ini.
3. **Pilih salah satu jalur:**
   - **Jalur dump (cepat):** pakai dump apa adanya, jangan jalankan `php artisan migrate`. Tabel `personal_access_tokens` untuk Sanctum sudah ada.
   - **Jalur latihan penuh:** tulis migration sendiri sesuai soal, lalu `php artisan migrate:fresh --seed`. Pakai dump ini hanya sebagai pembanding struktur dan data.

Password semua akun: `password`

| Email | Role |
|---|---|
| admin@booknest.test | admin |
| rina@booknest.test | member |
| budi@booknest.test | member |

## 2. Pakai Postman

1. Import **kedua** file JSON, lalu pilih environment **BookNest Local** (kanan atas).
2. Jalankan servernya: `php artisan serve` (default `http://localhost:8000`). Ubah `base_url` kalau beda.
3. Klik kanan koleksi -> **Run collection** -> jalankan **urut dari atas ke bawah**. Token dan slug tersimpan otomatis ke variabel koleksi.
4. Hasilnya hijau semua kalau backend-mu sesuai soal. Setiap tes merah menunjuk langsung ke bagian yang salah.
5. **Sebelum run ulang, import ulang `db-dump.sql`**, karena koleksi mengubah data (stok, pinjaman, buku baru).

### Asumsi format response (sesuaikan atau ubah script-nya)

| Hal | Asumsi |
|---|---|
| Login | `{"message": "...", "data": {"token": "...", "user": {...}}}` (token juga dibaca dari `token` / `access_token` di root) |
| Data biasa | dibungkus `data` |
| List | `data` berupa array (paginate Laravel -> `data` + `links` + `meta` ikut jalan; atau pakai `ResourceCollection`) |
| Error validasi | ada properti `errors` |
| Nama kolom | `status`, `fine`, `code`, `stock`, `slug`, `items[].book.categories` |

Soal tidak mengunci format ini, jadi kalau milikmu beda, ubah script tab **Tests** di request yang bersangkutan.

## 3. Nilai yang diharapkan (DB baru, sebelum Postman dijalankan)

| Cek | Nilai |
|---|---|
| Pinjaman aktif Rina / Budi | 1 / 2 |
| Stok Pragmatic Programmer | 0 (habis, untuk tes 409) |
| Stok Eloquent JavaScript | 1 |
| Summary: per status | `borrowed` 3, `returned` 2 |
| Summary: total denda | 6000 |
| Summary: top buku (total qty) | Cosmos = 2, Eloquent JavaScript = 2, lalu buku lain = 1 (urutan seri bebas) |
| Kode pinjaman berikutnya (hari ini 2026-12-02) | `LN-20261202-0001` |

Pinjaman seed `LN-20261125-0002` sengaja **sudah lewat jatuh tempo** (2026-11-28, 2 buku). Saat di-return, denda = 2 x hari terlambat x 1000, jadi nilainya bergantung tanggal hari ini.

## 4. ERD

```mermaid
erDiagram
    users ||--o{ loans : "meminjam"
    loans ||--|{ loan_items : "berisi"
    books ||--o{ loan_items : "dipinjam"
    books }o--o{ categories : "book_category"

    users { bigint id PK
            string name
            string email UK
            string password
            enum role "admin|member" }
    categories { bigint id PK
                 string name
                 string slug UK }
    books { bigint id PK
            string title
            string slug UK
            string author
            smallint year
            int stock }
    book_category { bigint book_id FK
                    bigint category_id FK }
    loans { bigint id PK
            string code UK
            bigint user_id FK
            enum status "borrowed|returned"
            tinyint loan_days
            datetime borrowed_at
            datetime due_at
            datetime returned_at
            int fine }
    loan_items { bigint id PK
                 bigint loan_id FK
                 bigint book_id FK
                 tinyint qty }
```

## 5. Skenario tes manual tambahan (belum diotomasi)

- Dua request pinjam buku terakhir yang sama **bersamaan** (dua tab Postman / Runner dengan iterasi paralel): stok tidak boleh negatif. Ini menguji `lockForUpdate()`.
- Matikan MySQL di tengah proses pinjam (atau lempar exception setelah `loan_items` pertama): tidak boleh ada `loans` yatim tanpa item.
- Member A membuka pinjaman milik member B lewat `GET /loans/{code}`: soal tidak mewajibkan 403, tapi di lomba sering dinilai sebagai bonus keamanan.
