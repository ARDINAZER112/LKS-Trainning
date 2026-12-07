// app/Models/Rating.php   -- use: lihat Use-Namespace/MALANG_use.php [Model]

class Rating extends Model
{
    protected $fillable = ['activity_id', 'score', 'comment'];

    public function activity() { return $this->belongsTo(Activity::class, 'activity_id'); }
}
