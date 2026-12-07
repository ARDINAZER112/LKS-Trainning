// Login admin berbasis SESSION (dashboard)  -- use: lihat 01 [Controller Web]

class AuthWebController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'id_card_number' => 'required',   // atau 'email'
            'password'       => 'required',
        ]);

        // is_admin = 1 ikut jadi syarat login. Kalau gagal -> pesan sama (tidak bocorkan alasan)
        if (Auth::attempt($credentials + ['is_admin' => 1], $request->boolean('remember'))) {
            $request->session()->regenerate();          // cegah session fixation
            return redirect()->intended('/dashboard');
        }

        return back()
            ->withErrors(['id_card_number' => 'Credentials are incorrect or you are not an admin'])
            ->onlyInput('id_card_number');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

// Catatan:
// - Kolom login bukan email -> Auth::attempt tetap jalan, asal key = nama kolom DB
// - Tabel users tanpa remember_token? hapus ->boolean('remember')
// - Tanpa email_verified_at pun aman
