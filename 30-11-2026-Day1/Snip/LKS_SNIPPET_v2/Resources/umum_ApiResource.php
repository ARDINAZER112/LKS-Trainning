// php artisan make:resource VacancyResource   -- use: lihat 01 [API Resource]
// (opsional; alternatif dari menulis array manual di controller)

class VacancyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'kopdes_name' => $this->kopdes_name,
            'address'     => $this->address,
            'category'    => [
                'id'           => $this->category->id,
                'job_category' => $this->category->job_category,
            ],
            'regional'    => $this->regional,
            'available_positions' => $this->positions->map(fn ($p) => [
                'id'              => $p->id,
                'position'        => $p->position,
                'capacity'        => $p->capacity,
                'remaining_quota' => $p->remaining_quota,
            ])->values(),
            // field kondisional:
            'notes' => $this->when($this->notes !== null, $this->notes),
            'created_at' => $this->created_at,
        ];
    }
}

// pakai di controller:
//   return VacancyResource::collection($vacancies);        // list
//   return new VacancyResource($vacancy);                  // satu
//
// !! Resource default MEMBUNGKUS hasil dengan key "data". Kalau format soal sudah
//    punya "status/message/data", lebih aman bungkus manual:
//   return response()->json([
//       'status' => 'success', 'message' => '...',
//       'data' => ['vacancies' => VacancyResource::collection($vacancies)->resolve()],
//   ]);
//   (->resolve() menghindari "data" ganda)
