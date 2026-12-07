<?php
// ============================================================
// KUMPULAN NAMESPACE + USE  (salin ke bagian ATAS file masing-masing)
// File snippet lain TIDAK memuat use/namespace, ambil dari sini.
// ============================================================


// ---------- [Controller API] app/Http/Controllers/XxxController.php
namespace App\Http\Controllers;

use App\Models\User;                              // ganti sesuai model yang dipakai
use App\Traits\ApiResponse;                       // kalau pakai trait
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;


// ---------- [Controller Web / Dashboard Admin]
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


// ---------- [Model]  app/Models/Xxx.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// khusus User:
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
// (tidak perlu use untuk relasi belongsTo/hasMany kalau tidak di-type-hint)


// ---------- [Middleware]  app/Http/Middleware/AdminOnly.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


// ---------- [FormRequest]  app/Http/Requests/StoreXxxRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


// ---------- [API Resource]  app/Http/Resources/XxxResource.php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


// ---------- [Trait]  app/Traits/ApiResponse.php
namespace App\Traits;

// (tidak butuh use)


// ---------- [Migration]  database/migrations/xxxx_create_xxx_table.php
// (anonymous class, tidak ada namespace)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


// ---------- [Seeder]  database/seeders/XxxSeeder.php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


// ---------- [bootstrap/app.php]  (Laravel 11)
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Http\Middleware\AdminOnly;


// ---------- [routes/api.php]
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


// ---------- [routes/web.php]
use App\Http\Controllers\Web\AuthWebController;     // sesuaikan folder/nama
use Illuminate\Support\Facades\Route;
