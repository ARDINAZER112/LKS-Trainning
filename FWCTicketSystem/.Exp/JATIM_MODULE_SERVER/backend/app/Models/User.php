<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'users';

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',   // di-hash otomatis saat diisi
            'is_admin' => 'integer',  // 0 / 1, bukan boolean (sesuai contoh respons)
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
