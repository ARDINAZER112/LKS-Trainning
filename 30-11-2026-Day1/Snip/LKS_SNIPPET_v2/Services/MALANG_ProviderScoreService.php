// app/Services/ProviderScoreService.php   (buat folder app/Services sendiri)
// use: lihat Use-Namespace/MALANG_use.php [Service]
//
// !!! RUMUS SKOR TIDAK ADA DI SOAL ("predefined rules") !!!
// Yang di bawah ini ASUMSI. Tanyakan ke panitia, lalu ubah HANYA konstanta + method hitung().

class ProviderScoreService
{
    private const RATING_MAX = 5;                                   // skala rating 1..5
    private const PENALTY    = ['low' => 2, 'medium' => 5, 'high' => 10];   // poin dikurangi per issue

    /** Semua provider (yang belum dihapus) + skornya, urut id */
    public function all()
    {
        return Provider::query()
            ->withAvg('ratings as avg_rating', 'score')
            ->withCount([
                'ratings as total_ratings',
                'issues  as total_issues',
                'issues  as low_issues'    => fn ($q) => $q->where('issues.severity', 'low'),
                'issues  as medium_issues' => fn ($q) => $q->where('issues.severity', 'medium'),
                'issues  as high_issues'   => fn ($q) => $q->where('issues.severity', 'high'),
            ])
            ->orderBy('providers.id')
            ->get()
            ->map(fn ($p) => $this->format($p));
    }

    private function format($p): array
    {
        return [
            'provider_id'   => $p->id,
            'provider_name' => $p->name,
            'score'         => $this->hitung($p),
            'total_ratings' => (int) $p->total_ratings,
            'total_issues'  => (int) $p->total_issues,
        ];
    }

    // ASUMSI: skor = (rata-rata rating / 5 * 100) - penalti issue, minimal 0, 2 desimal
    private function hitung($p): float
    {
        $base = ((float) $p->avg_rating) / self::RATING_MAX * 100;     // null -> 0

        $penalty = $p->low_issues    * self::PENALTY['low']
                 + $p->medium_issues * self::PENALTY['medium']
                 + $p->high_issues   * self::PENALTY['high'];

        return max(0, round($base - $penalty, 2));
    }
}

// Variasi yang mungkin diminta panitia (ubah di hitung()):
//  - hanya issue berstatus 'open' yang mengurangi skor  -> tambah where('issues.status','open') di withCount
//  - skor 0..5 (tanpa kali 100)                          -> $base = avg_rating
//  - penalti persentase dari total activity
