<?php

namespace App\Services;

use App\Models\Provider;

class ProviderScoreService
{
    private const RATING_MAX = 5;
    private const PENALTY = ['low' => 2, 'medium' => 5, 'high' => 10];

    public function all()
    {
        return Provider::query()
        ->withAvg('ratings as avg_ratings', 'score')
        ->withCount([
            'ratings as total_ratings',
            'issues as total_issues',
            'issues as low_issues' => fn ($q) => $q->where('issues.severity', 'low'),
            'issues as medium_issues' => fn ($q) => $q->where('issues.severity', 'medium'),
            'issues as high_issues'  => fn ($q) => $q->where('issues.severity', 'high'),
        ])
        ->orderBy('providers.id')
        ->get()
        ->map(fn ($p) => $this->format($p));
    }

    private function format($p):array
    {
        return [
            'provider_id' => $p->id,
            'provider_name' => $p->name,
            'score' => $this->hitung($p),
            'total_ratings' => (int) $p->total_ratings,
            'total_issues' => (int) $p->total_issues,
        ];
    }

    private function hitung($p):float
    {
        $base = ((float) $p->avg_ratings) / self::RATING_MAX * 100;

        $penalty = $p->low_issues * self::PENALTY['low']
        + $p->medium_issues * self::PENALTY['medium']
        + $p->high_issues * self::PENALTY['high'];

        return max(0, round($base - $penalty, 2));
    }
}