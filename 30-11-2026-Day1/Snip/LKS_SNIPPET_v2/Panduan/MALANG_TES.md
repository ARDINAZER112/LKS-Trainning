# TES CEPAT (curl)  — ganti HOST bila perlu

```
HOST=http://127.0.0.1:8000
H="Accept: application/json"
```

## 1. Login (admin)
```
curl -s -X POST $HOST/api/login -H "$H" -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'
```
Harus: 200, `data` berisi id, name, email, token.  Simpan token:
```
TOKEN=isi_token_disini
A="Authorization: Bearer $TOKEN"
```

## 2. Kasus-kasus yang dinilai
| Tes | Perintah (ringkas) | Harus |
|---|---|---|
| Login salah | login dgn password salah | 401 "Username or password incorrect" |
| Login kosong | body `{}` | 422 "Validation error" + errors |
| Tanpa token | `curl -H "$H" $HOST/api/providers` | 401 "Unauthenticated" |
| Tanpa header Accept | request tanpa `-H "$H"` | tetap JSON (bukan HTML/redirect) |
| List provider | `GET /api/providers` (admin) | 200, `data.providers[]` |
| Create | POST body lengkap | 201, `data.id` |
| Create duplikat phone/email | POST lagi | 422 |
| Update | `PUT /api/providers/ID` body parsial | 200 |
| Update id ngawur | `PUT /api/providers/9999` | 404 "Resource not found" |
| Delete | `DELETE /api/providers/ID` | 204 tanpa body |
| Delete lalu delete lagi | ulang | 404 |
| User biasa -> endpoint admin | login evaluator1, `GET /api/providers` | 403 |
| User biasa -> analitik | `GET /api/providers/ranking` | 200 |
| Scores/ranking/problematic | GET | array; ranking turun, problematic naik |
| Summary | GET /api/summary | 4 field, angka masuk akal |
| Logout | POST /api/logout lalu pakai token lama | 200, lalu 401 |

## 3. Cek angka ke database (sanity check skor)
```sql
-- jumlah rating & issue per provider (harus sama dengan total_ratings / total_issues di API)
SELECT p.id, p.name,
       COUNT(DISTINCT r.id) AS total_ratings,
       COUNT(DISTINCT i.id) AS total_issues,
       AVG(r.score)         AS avg_rating
FROM providers p
LEFT JOIN activities a ON a.provider_id = p.id
LEFT JOIN ratings r    ON r.activity_id = a.id
LEFT JOIN issues i     ON i.activity_id = a.id
WHERE p.deleted_at IS NULL
GROUP BY p.id, p.name;
```
Kalau total di API beda dengan query ini -> cek relasi hasManyThrough di model Provider.
