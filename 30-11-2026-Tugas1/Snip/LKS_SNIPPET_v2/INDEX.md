# LKS SNIPPET v2 — per folder (mengikuti struktur Laravel)

File berawalan **MALANG_** = khusus soal Kota Malang & Batu (Provider Performance).
File berawalan **umum_**   = snippet umum yang dipakai semua soal LKS (dari paket sebelumnya).

| Folder | Isi | Masuk ke |
|---|---|---|
| Models/ | model + relasi database (+ MALANG_RELASI.md diagram relasi) | app/Models |
| Controllers/ | controller (API, web session, transaksi) | app/Http/Controllers |
| Middleware/ | role / admin | app/Http/Middleware |
| Requests/ | FormRequest + aturan validasi | app/Http/Requests |
| Resources/ | API Resource | app/Http/Resources |
| Traits/ | ApiResponse | app/Traits |
| Services/ | logika skor | app/Services |
| Migrations/ | migration / SQL tambah kolom | database/migrations |
| Seeders/ | seeder | database/seeders |
| Routes/ | api.php, web.php | routes/ |
| Bootstrap/ | handler error + alias middleware | bootstrap/app.php |
| Views/ | blade (dashboard admin) | resources/views |
| Query/ | query Eloquent/Query Builder yang sering dipakai | referensi |
| Use-Namespace/ | semua namespace + use, terpisah dari isi file | bagian atas tiap file |
| Panduan/ | struktur, langkah kerja, tes, config/export | bacaan |
| VSCode/ | lks.code-snippets (ketik prefix `lks-`) | folder snippet VS Code |

Mulai dari: **Panduan/MALANG_LANGKAH_KERJA.md**
Prefix VS Code soal Malang: `lks-ml-...` (mis. `lks-ml-provider-ctrl`, `lks-ml-score`)
