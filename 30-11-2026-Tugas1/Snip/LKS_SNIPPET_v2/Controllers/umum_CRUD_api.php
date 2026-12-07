// Controller CRUD API  -- use: lihat 01 [Controller API]

class ItemController extends Controller
{
    // GET /items?search=&category_id=&page=
    public function index(Request $request)
    {
        $items = Item::with(['category', 'regional'])
            ->when($request->search,      fn ($q, $v) => $q->where('name', 'like', "%$v%"))
            ->when($request->category_id, fn ($q, $v) => $q->where('category_id', $v))
            ->when($request->province,    fn ($q, $v) => $q->whereHas('regional', fn ($r) => $r->where('province', $v)))
            ->orderBy('id')                    // urutan sering diminta soal!
            ->get();                           // atau ->paginate(10)

        return response()->json([
            'status'  => 'success',
            'message' => 'Items retrieved successfully',
            'data'    => ['items' => $items],
        ], 200);
    }

    // GET /items/{item}   (404 otomatis kalau tidak ada -> ditangani handler)
    public function show(Item $item)
    {
        $item->load(['category', 'regional']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Item retrieved successfully',
            'data'    => ['item' => $item],
        ], 200);
    }

    // POST /items
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'note'        => 'nullable|string',
            'type'        => ['required', Rule::in(['A', 'B', 'C'])],
        ]);

        $item = Item::create($data + ['user_id' => $request->user()->id]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Item created successfully',
            'data'    => ['item' => $item],
        ], 201);
    }

    // PUT /items/{item}
    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'name'  => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric',
        ]);

        // cek kepemilikan
        if ($item->user_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Forbidden'], 403);
        }

        $item->update($data);

        return response()->json(['status' => 'success', 'message' => 'Item updated successfully',
                                 'data' => ['item' => $item->fresh()]], 200);
    }

    // DELETE /items/{item}
    public function destroy(Request $request, Item $item)
    {
        $item->delete();
        return response()->json(['status' => 'success', 'message' => 'Item deleted successfully'], 200);
    }
}

// !! JANGAN PERNAH: $model->update($request->all()) di method GET / tanpa validate
//    (user bisa menimpa kolom apa saja, mis. status = ACCEPTED)
// !! Pakai $request->validate() lalu update($data), bukan $request->all()
//
// Kode status umum:  200 OK | 201 created | 401 unauth | 403 forbidden |
//                    404 not found | 409 conflict | 422 validation
