# RELASI DATABASE (dari ER Diagram soal Malang)

```
providers (id, name, contact_person, phone, email, address, status, deleted_at)
    │ 1
    │
    N
activities (id, provider_id, title, description, activity_date, location, portions_served)
    │ 1                     │ 1
    │                       │
    N                       N
ratings (activity_id, score, comment)      issues (activity_id, title, description, severity, status)

users (id, name, email, password, role)   <- berdiri sendiri, hanya untuk login
```

| Model      | Relasi                                                              | Kunci |
|------------|---------------------------------------------------------------------|-------|
| Provider   | hasMany activities                                                  | activities.provider_id |
| Provider   | hasManyThrough ratings / issues (lewat activities)                  | activities.provider_id, ratings.activity_id |
| Activity   | belongsTo provider; hasMany ratings; hasMany issues                 | provider_id, activity_id |
| Rating     | belongsTo activity                                                  | activity_id |
| Issue      | belongsTo activity                                                  | activity_id |

## Catatan
- providers memakai **SoftDeletes**: `delete()` hanya mengisi deleted_at. Query otomatis
  mengabaikan data terhapus; id yang sudah dihapus -> route model binding -> 404.
- rating/issue TIDAK punya provider_id. Untuk hitung per provider pakai hasManyThrough
  (`withCount('ratings')`, `withAvg('ratings', 'score')`), jangan join manual kecuali perlu.
- Unique `phone`/`email` pada provider yang soft-deleted tetap dianggap terpakai (kecuali pakai
  `Rule::unique(...)->whereNull('deleted_at')`).
