// app/Traits/ApiResponse.php  -- use: lihat 01 [Trait]
// (opsional, biar tidak tulis response()->json berulang)

trait ApiResponse
{
    protected function success($data = null, string $message = 'Success', int $code = 200)
    {
        $body = ['status' => 'success', 'message' => $message];
        if ($data !== null) {
            $body['data'] = $data;
        }
        return response()->json($body, $code);
    }

    protected function error(string $message, int $code = 400, $errors = null)
    {
        $body = ['status' => 'error', 'message' => $message];
        if ($errors !== null) {
            $body['errors'] = $errors;
        }
        return response()->json($body, $code);
    }
}

// ---- cara pakai di controller:
// class ItemController extends Controller
// {
//     use ApiResponse;     // + use App\Traits\ApiResponse; di atas
//
//     public function show(Item $item)
//     {
//         return $this->success(['item' => $item], 'Item retrieved successfully');
//     }
//
//     public function store(...)
//     {
//         if ($sudahAda) return $this->error('Already submitted', 409);
//         return $this->success(['item' => $item], 'Created', 201);
//     }
// }
