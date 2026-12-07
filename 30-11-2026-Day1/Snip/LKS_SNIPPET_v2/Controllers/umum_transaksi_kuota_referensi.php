// Pola "pesan kuota + nomor referensi" (selalu muncul: booking, apply, order)
// -- use: lihat 01 [Controller API]

public function store(Request $request)
{
    $data = $request->validate([
        'vacancy_id'  => 'required|exists:job_vacancies,id',
        'positions'   => 'required|array|min:1',
        'positions.*' => 'integer|exists:vacancy_positions,id',
        'notes'       => 'nullable|string',
    ]);

    $user = $request->user();

    // 1) cek syarat -> 403
    $validation = CitizenValidation::where('user_id', $user->id)->first();
    if (! $validation || $validation->status !== 'ACCEPTED') {
        return response()->json(['status' => 'error', 'message' => 'Validation must be accepted'], 403);
    }

    try {
        $application = DB::transaction(function () use ($user, $data) {

            // 2) sudah pernah apply? (lock biar tidak balapan)
            if (JobApplication::where('user_id', $user->id)->lockForUpdate()->exists()) {
                return null;
            }

            // 3) kunci baris kuota, cek habis
            $positions = VacancyPosition::whereIn('id', $data['positions'])->lockForUpdate()->get();
            if ($positions->contains(fn ($p) => $p->remaining_quota <= 0)) {
                return null;
            }

            // 4) buat data dengan referensi sementara
            $app = JobApplication::create([
                'user_id'               => $user->id,
                'vacancy_id'            => $data['vacancy_id'],
                'application_reference' => 'TMP-'.Str::uuid(),
                'notes'                 => $data['notes'] ?? null,
                'application_status'    => 'PENDING',
            ]);

            // 5) referensi final dari ID:  APP-YYMMDD-XXXX
            $app->update([
                'application_reference' => sprintf('APP-%s-%04d', $app->created_at->format('ymd'), $app->id),
            ]);

            // 6) kurangi kuota + simpan pivot
            foreach ($positions as $p) {
                $p->decrement('remaining_quota');
                JobApplicationPosition::create([
                    'application_id' => $app->id,
                    'position_id'    => $p->id,
                    'status'         => 'PENDING',
                ]);
            }

            return $app;
        });
    } catch (UniqueConstraintViolationException $e) {
        $application = null;             // unique(user_id) kena balapan
    }

    // 7) gagal -> 409
    if (! $application) {
        return response()->json(['status' => 'error', 'message' => 'Quota not enough or already applied'], 409);
    }

    return response()->json(['status' => 'success', 'message' => 'Submitted',
                             'data' => ['application' => $application]], 201);
}

// Variasi nomor referensi:
//   sprintf('RPT-%s-%04d', now()->format('ymd'), $id)
//   'INV-'.date('Ym').'-'.str_pad($id, 5, '0', STR_PAD_LEFT)
//
// DB::transaction otomatis rollback kalau ada exception.
// Manual:  DB::beginTransaction(); try { ...; DB::commit(); } catch (\Throwable $e) { DB::rollBack(); throw $e; }
