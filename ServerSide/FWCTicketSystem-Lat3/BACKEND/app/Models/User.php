<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
        use HasApiTokens;
        protected $fillable = ['name', 'email', 'password'];
        protected $hidden = ['password', 'remember_token'];
        protected function casts(): array
        {
            return ['password' => 'hashed', 'is_admin' => 'integer'];
        }
}
