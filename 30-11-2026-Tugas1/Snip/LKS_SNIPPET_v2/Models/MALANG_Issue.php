// app/Models/Issue.php   -- use: lihat Use-Namespace/MALANG_use.php [Model]

class Issue extends Model
{
    protected $fillable = ['activity_id', 'title', 'description', 'severity', 'status'];
    // severity: low | medium | high      status: open | resolved

    public function activity() { return $this->belongsTo(Activity::class, 'activity_id'); }
}
