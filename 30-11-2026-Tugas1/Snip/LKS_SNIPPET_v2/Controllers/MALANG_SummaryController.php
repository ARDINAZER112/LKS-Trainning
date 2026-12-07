// app/Http/Controllers/SummaryController.php   -- use: lihat Use-Namespace/MALANG_use.php [Controller Summary]

class SummaryController extends Controller
{
    // GET /api/summary
    public function index(ProviderScoreService $scores)
    {
        $rows = $scores->all();

        return response()->json([
            'status'  => 'success',
            'message' => 'Summary retrieved successful',
            'data'    => [
                'total_provider' => Provider::count(),     // tidak menghitung yang soft-deleted
                'total_ratings'  => Rating::count(),
                'total_issues'   => Issue::count(),
                // ASUMSI: rata-rata dari skor semua provider (bukan rata-rata rating mentah)
                'average_score'  => round($rows->avg('score') ?? 0, 2),
            ],
        ], 200);
    }
}
