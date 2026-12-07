// app/Http/Controllers/AnalyticsController.php   -- use: lihat Use-Namespace/MALANG_use.php [Controller Analytics]
// Role: admin & user

class AnalyticsController extends Controller
{
    public function __construct(private ProviderScoreService $scores)
    {
    }

    // GET /api/providers/scores
    public function scores()
    {
        return $this->respond('Provider’s scores retrieved successful', $this->scores->all());
    }

    // GET /api/providers/ranking   (skor menurun)
    public function ranking()
    {
        return $this->respond('Provider’s ranking retrieved successful',
            $this->scores->all()->sortByDesc('score'));
    }

    // GET /api/providers/problematic   (skor menaik)
    public function problematic()
    {
        return $this->respond('Problematic providers retrieved successful',
            $this->scores->all()->sortBy('score'));
    }

    private function respond(string $message, $rows)
    {
        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $rows->values()->all(),     // ->values() agar JSON berbentuk array []
        ], 200);
    }
}

// Catatan: tanda ’ (melengkung) mengikuti PDF soal. Kalau panitia memakai ' (lurus), ganti.
// Catatan: "problematic" di soal tanpa ambang batas -> semua provider urut skor naik.
