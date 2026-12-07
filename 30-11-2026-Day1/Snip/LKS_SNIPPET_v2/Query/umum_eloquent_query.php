// Query yang paling sering dipakai  (Eloquent + Query Builder)

// ---------- ambil data
Item::all();
Item::find($id);                          // null kalau tidak ada
Item::findOrFail($id);                    // 404 otomatis
Item::where('status', 'ACCEPTED')->first();
Item::where('user_id', $uid)->exists();
Item::whereIn('id', [1, 2, 3])->get();
Item::orderBy('id')->get();               // asc
Item::orderByDesc('created_at')->get();
Item::latest()->first();                  // terbaru

// ---------- relasi
Item::with(['category', 'regional'])->get();          // eager load (hindari N+1)
Item::with('regional:id,province,district')->get();   // pilih kolom
Item::with('positions')->withCount('positions')->get();
Item::whereHas('regional', fn ($q) => $q->where('province', 'Jawa Timur'))->get();
Item::has('positions')->get();
$item->load('category');                              // lazy eager load

// ---------- filter opsional (query string)
Item::query()
    ->when($request->province, fn ($q, $v) => $q->where('province', $v))
    ->when($request->search,   fn ($q, $v) => $q->where('name', 'like', "%$v%"))
    ->get();

// ---------- agregat
Item::count();
Item::sum('amount');
Item::avg('rating');                      // round($x, 1) untuk 1 desimal
Item::max('price');
DB::table('vacancy_positions')->sum('remaining_quota');

// ---------- group by
DB::table('job_applications')
    ->select('application_status', DB::raw('COUNT(*) as total'))
    ->groupBy('application_status')
    ->get();

// ---------- join manual
DB::table('job_applications as a')
    ->join('users as u', 'u.id', '=', 'a.user_id')
    ->join('job_vacancies as v', 'v.id', '=', 'a.vacancy_id')
    ->select('a.id', 'u.name', 'v.kopdes_name')
    ->orderBy('a.id')
    ->get();

// ---------- tulis
Item::create([...]);                      // butuh $fillable
$item->update([...]);
$item->increment('views');                $item->decrement('remaining_quota');
Item::updateOrCreate(['key' => 1], ['name' => 'x']);
Item::firstOrCreate(['key' => 1], ['name' => 'x']);
$item->delete();
Item::whereIn('id', $ids)->delete();
$item->tags()->attach($tagId);            $item->tags()->sync([1, 2, 3]);  // pivot

// ---------- paginate
Item::paginate(10);                       // blade: {{ $items->links() }}

// ---------- map response
$items->map(fn ($i) => ['id' => $i->id, 'name' => $i->name])->values()->all();
// ->values() penting agar JSON jadi array [] bukan object {}

// ---------- tanggal
use Carbon\Carbon;   // (taruh di atas file)
now();                                    Carbon::now('Asia/Jakarta');
now()->format('ymd');                     // 260721
Carbon::parse($str)->format('F j, Y \a\t g:i A');   // July 21, 2026 at 12:00 PM
