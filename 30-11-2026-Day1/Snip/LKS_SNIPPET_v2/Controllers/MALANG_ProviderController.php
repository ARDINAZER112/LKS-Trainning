// app/Http/Controllers/ProviderController.php   -- use: lihat Use-Namespace/MALANG_use.php [Controller Provider]
// Semua method hanya untuk role admin (dijaga middleware role:admin di route)

class ProviderController extends Controller
{
    // GET /api/providers
    public function index()
    {
        $providers = Provider::orderBy('id')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Providers retrieved successful',
            'data'    => [
                // Postman soal membaca  data.providers[0].id  -> daftar dibungkus key "providers"
                'providers' => $providers->map->toApi()->values()->all(),
            ],
        ], 200);
    }

    // POST /api/providers
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone'          => 'required|string|max:20|unique:providers,phone',
            'email'          => 'required|email|max:255|unique:providers,email',
            'address'        => 'required|string',
        ]);

        $provider = Provider::create($data);
        $provider->refresh();                   // supaya kolom default (status) ikut terisi

        return response()->json([
            'status'  => 'success',
            'message' => 'Provider created successful',
            'data'    => $provider->toApi(),    // Postman membaca data.id (datar)
        ], 201);
    }

    // PUT /api/providers/{provider}     -> id tidak ada / sudah soft-deleted = 404 otomatis
    public function update(Request $request, Provider $provider)
    {
        $data = $request->validate([
            'name'           => 'nullable|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone'          => ['nullable', 'string', 'max:20', Rule::unique('providers', 'phone')->ignore($provider->id)],
            'email'          => ['nullable', 'email', 'max:255', Rule::unique('providers', 'email')->ignore($provider->id)],
            'address'        => 'nullable|string',
            'status'         => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        // "nullable" = boleh tidak dikirim. Buang yang null supaya kolom NOT NULL tidak ditimpa null
        $provider->update(array_filter($data, fn ($v) => ! is_null($v)));

        return response()->json([
            'status'  => 'success',
            'message' => 'Provider updated successful',
            'data'    => $provider->fresh()->toApi(),
        ], 200);
    }

    // DELETE /api/providers/{provider}
    public function destroy(Provider $provider)
    {
        $provider->delete();                    // soft delete (isi deleted_at)

        return response()->noContent();         // 204, tanpa body
    }
}
