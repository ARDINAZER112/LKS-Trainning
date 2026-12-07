// ======= Model biasa =======  -- use: lihat 01 [Model]
class Vacancy extends Model
{
    use HasFactory;

    protected $table = 'job_vacancies';          // wajib kalau nama tabel != jamak default

    protected $fillable = ['regional_id', 'job_category_id', 'name', 'address'];
    // atau: protected $guarded = [];

    protected $hidden = ['pivot'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_audited_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    // ----- relasi (FK DITULIS EKSPLISIT supaya tidak salah tebak) -----
    public function regional()  { return $this->belongsTo(Regional::class, 'regional_id'); }
    public function category()  { return $this->belongsTo(Category::class, 'job_category_id'); }
    public function positions() { return $this->hasMany(Position::class, 'vacancy_id'); }
    public function tags()      { return $this->belongsToMany(Tag::class, 'vacancy_tag', 'vacancy_id', 'tag_id'); }
    public function owner()     { return $this->hasOne(Owner::class, 'vacancy_id'); }
}


// ======= Model User (untuk Sanctum + login) =======
class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = ['id_card_number', 'name', 'born_date', 'gender', 'address',
                           'regional_id', 'is_admin', 'role', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_admin' => 'integer'];
    }

    public function regional() { return $this->belongsTo(Regional::class, 'regional_id'); }
}

// ATURAN:
// - Nama file = nama class (PascalCase): JobVacancy.php, bukan jobvacancy.php
// - Kolom FK diisi di relasi: belongsTo(Model, 'kolom_fk_di_tabel_ini')
//                             hasMany(Model, 'kolom_fk_di_tabel_lain')
// - 'password' => 'hashed' -> JANGAN Hash::make lagi di controller (jadi double hash)
// - Tidak ada kolom created_at/updated_at?  public $timestamps = false;
// - Primary key bukan id?                   protected $primaryKey = 'kode';
