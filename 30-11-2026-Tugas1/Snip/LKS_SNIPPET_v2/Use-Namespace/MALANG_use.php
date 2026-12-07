<?php
// namespace + use untuk file-file soal Malang. Salin ke ATAS file masing-masing.

// ---------- [Model User]   app/Models/User.php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

// ---------- [Model Provider]   app/Models/Provider.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// ---------- [Model]   Activity / Rating / Issue
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// ---------- [Service]   app/Services/ProviderScoreService.php
namespace App\Services;

use App\Models\Provider;

// ---------- [Middleware]   app/Http/Middleware/RoleMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// ---------- [Controller Auth]
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// ---------- [Controller Provider]
namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// ---------- [Controller Analytics]
namespace App\Http\Controllers;

use App\Services\ProviderScoreService;

// ---------- [Controller Summary]
namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Provider;
use App\Models\Rating;
use App\Services\ProviderScoreService;

// ---------- [bootstrap/app.php]
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

// ---------- [routes/api.php]
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\SummaryController;
use Illuminate\Support\Facades\Route;

// ---------- [Migration]
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
