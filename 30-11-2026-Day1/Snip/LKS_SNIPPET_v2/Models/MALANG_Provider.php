// app/Models/Provider.php   -- use: lihat Use-Namespace/MALANG_use.php [Model Provider]
// Tabel providers punya kolom deleted_at -> WAJIB SoftDeletes

class Provider extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'contact_person', 'phone', 'email', 'address', 'status'];

    // ----- RELASI -----
    // provider 1 --- N activities
    public function activities()
    {
        return $this->hasMany(Activity::class, 'provider_id');
    }

    // provider -> activities -> ratings   (lewat activities)
    public function ratings()
    {
        return $this->hasManyThrough(Rating::class, Activity::class, 'provider_id', 'activity_id');
        //                           model tujuan  | model perantara | FK di perantara | FK di tujuan
    }

    // provider -> activities -> issues
    public function issues()
    {
        return $this->hasManyThrough(Issue::class, Activity::class, 'provider_id', 'activity_id');
    }

    // bentuk response sesuai soal (field tambahan diperbolehkan, tapi ini yang wajib)
    public function toApi(): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'contact_person' => $this->contact_person,
            'phone'          => $this->phone,
            'email'          => $this->email,
            'address'        => $this->address,
            'status'         => $this->status,
        ];
    }
}
