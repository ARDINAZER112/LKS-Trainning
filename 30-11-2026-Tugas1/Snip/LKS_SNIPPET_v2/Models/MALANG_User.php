// app/Models/User.php   -- use: lihat Use-Namespace/MALANG_use.php [Model User]
// Tabel users di db.sql TIDAK punya kolom role -> tambahkan dulu (Migrations/MALANG_add_role_to_users.php)

class User extends Authenticatable
{
    use HasApiTokens;                       // wajib untuk createToken()

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];    // otomatis di-hash, jangan Hash::make lagi
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
