// AuthController (API + Sanctum)  -- use: lihat 01 [Controller API]
// butuh: use HasApiTokens di model User

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'id_card_number' => 'required|digits:16|unique:users,id_card_number',
            'name'           => 'required|string',
            'born_date'      => 'required|date_format:Y-m-d',
            'gender'         => 'required|in:male,female',
            'address'        => 'required|string',
            'regional_id'    => 'required|exists:regionals,id',
            'password'       => 'required|string|min:6',
        ]);

        $user = User::create($data + ['role' => 'citizen', 'is_admin' => 0]);
        // password otomatis di-hash oleh cast 'hashed' di model

        return response()->json([
            'status'  => 'success',
            'message' => 'Registration successfully',
            'data'    => [
                'user' => [
                    'id'             => $user->id,
                    'id_card_number' => $user->id_card_number,
                    'name'           => $user->name,
                    'born_date'      => $user->born_date,
                    'gender'         => $user->gender,
                    'address'        => $user->address,
                    'regional_id'    => (int) $user->regional_id,
                    'updated_at'     => $user->updated_at,
                    'created_at'     => $user->created_at,
                    'token'          => $user->createToken('auth')->plainTextToken,
                ],
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'id_card_number' => 'required',
            'password'       => 'required',
        ]);

        $user = User::with('regional')->where('id_card_number', $request->id_card_number)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'ID card number or password incorrect',
            ], 401);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Logged in successfully',
            'data'    => [
                'user' => [
                    'id'             => $user->id,
                    'id_card_number' => $user->id_card_number,
                    'name'           => $user->name,
                    'is_admin'       => $user->is_admin,
                    'regional'       => $user->regional,
                    'token'          => $user->createToken('auth')->plainTextToken,
                ],
            ],
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();   // hapus token yang sedang dipakai
        // $request->user()->tokens()->delete();            // hapus SEMUA token user

        return response()->json(['status' => 'success', 'message' => 'Logout successfully'], 200);
    }
}
