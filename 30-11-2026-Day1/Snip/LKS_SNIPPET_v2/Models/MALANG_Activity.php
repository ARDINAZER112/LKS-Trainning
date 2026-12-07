// app/Models/Activity.php   -- use: lihat Use-Namespace/MALANG_use.php [Model]

class Activity extends Model
{
    protected $fillable = ['provider_id', 'title', 'description', 'activity_date', 'location', 'portions_served'];

    protected function casts(): array
    {
        return ['activity_date' => 'date'];
    }

    public function provider() { return $this->belongsTo(Provider::class, 'provider_id'); }
    public function ratings()  { return $this->hasMany(Rating::class, 'activity_id'); }
    public function issues()   { return $this->hasMany(Issue::class, 'activity_id'); }
}
