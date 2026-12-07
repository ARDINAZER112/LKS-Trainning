# Snippet — FWC Ticketing System
Kode di bawah diambil langsung dari project di `JATIM_MODULE_SERVER.zip`.

## Routes API
`backend/routes/api.php`

```php
<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\FixtureController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

// Publik
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/fixtures', [FixtureController::class, 'index']);
Route::get('/fixtures/{fixture}', [FixtureController::class, 'show']);

// Dipanggil payment gateway simulator (tanpa token)
Route::post('/webhook/payment/paid', [WebhookController::class, 'paid']);

// Terproteksi (Bearer token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/{booking}', [BookingController::class, 'show']);
});
```

## Routes Admin (web)
`backend/routes/web.php`

```php
<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/login', [AdminController::class, 'loginForm'])->name('login');
Route::post('/login', [AdminController::class, 'login']);
Route::match(['get', 'post'], '/logout', [AdminController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/fixtures', [AdminController::class, 'fixtures']);
    Route::get('/stadiums', [AdminController::class, 'stadiums']);
    Route::get('/teams', [AdminController::class, 'teams']);
});
```

## bootstrap/app.php — error JSON (401/422/404) & middleware
`backend/bootstrap/app.php`

```php
<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['admin' => \App\Http\Middleware\EnsureAdmin::class]);
        // API selalu JSON
        $middleware->api(prepend: [\App\Http\Middleware\ForceJson::class]);
        // Reservasi 30 detik: expired dicek "lazy" di setiap request
        $middleware->appendToGroup('api', \App\Http\Middleware\ExpirePendingBookings::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\ExpirePendingBookings::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // ERR401
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['status' => 'error', 'message' => 'Authentication required'], 401);
            }
        });

        // ERR422 — pesan tanpa titik di akhir, "errors" berupa object
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                $errors = [];
                foreach ($e->errors() as $field => $messages) {
                    $errors[$field] = array_map(fn ($m) => rtrim($m, '.'), $messages);
                }

                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid request data',
                    'errors' => $errors,
                ], 422);
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['status' => 'error', 'message' => 'Resource not found'], 404);
            }
        });
    })->create();
```

## Booking: kuota, reference BK-YYMMDD-XXXX, fee 5%, reservasi 30 detik
`backend/app/Http/Controllers/Api/BookingController.php`

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\FixtureTicket;
use App\Services\BookingService;
use App\Support\Present;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    private const WITH = [
        'fixtureTicket.stadiumSection',
        'fixtureTicket.fixture.homeTeam',
        'fixtureTicket.fixture.awayTeam',
        'fixtureTicket.fixture.stadium',
    ];

    public function index(Request $request)
    {
        // Urutan id ascending (default). Ganti ke ->orderByDesc('id') bila ingin terbaru dulu.
        $bookings = Booking::with(self::WITH)
            ->where('user_id', $request->user()->id)
            ->orderBy('id')
            ->get()
            ->map(fn ($b) => Present::booking($b, true))
            ->values();

        return response()->json([
            'status' => 'success',
            'message' => 'Bookings retrieved successfully',
            'data' => ['bookings' => $bookings],
        ]);
    }

    public function show(Request $request, int $booking)
    {
        $booking = Booking::with(self::WITH)
            ->where('user_id', $request->user()->id)
            ->find($booking);

        if (! $booking) {
            return response()->json(['status' => 'error', 'message' => 'Booking not found'], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Booking details retrieved successfully',
            'data' => ['booking' => Present::booking($booking, true)],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fixture_ticket_id' => 'required|integer|exists:fixture_tickets,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $booking = DB::transaction(function () use ($data, $request) {
            // lock baris tiket supaya dua request bersamaan tidak oversell
            $ticket = FixtureTicket::whereKey($data['fixture_ticket_id'])->lockForUpdate()->first();

            if ($ticket->remaining_quota < $data['quantity']) {
                return null;
            }

            $subtotal = $ticket->price * $data['quantity'];
            $fee = round($subtotal * BookingService::FEE_RATE, 2);
            $now = now()->utc();

            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'fixture_ticket_id' => $ticket->id,
                'booking_reference' => 'TMP-'.uniqid(), // diganti setelah id diketahui
                'currency' => $ticket->currency,
                'quantity' => $data['quantity'],
                'subtotal_amount' => $subtotal,
                'service_fee' => $fee,
                'total_amount' => $subtotal + $fee,
                'payment_status' => 'PENDING',
                'payment_expired_at' => $now->copy()->addSeconds(BookingService::RESERVATION_SECONDS),
            ]);

            // BK-YYMMDD-XXXX (tanggal Asia/Jakarta, id 4 digit)
            $booking->update([
                'booking_reference' => 'BK-'
                    .$now->copy()->setTimezone(Present::TZ)->format('ymd')
                    .'-'.str_pad((string) $booking->id, 4, '0', STR_PAD_LEFT),
            ]);

            // reservasi langsung: kurangi kuota
            $ticket->decrement('remaining_quota', $data['quantity']);

            return $booking->fresh();
        });

        if (! $booking) {
            return response()->json(['status' => 'error', 'message' => 'Not enough quota available'], 409);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Booking created successfully',
            'data' => ['booking' => Present::createdBooking($booking)],
        ], 201);
    }
}
```

## Expire otomatis + kembalikan kuota
`backend/app/Services/BookingService.php`

```php
<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\FixtureTicket;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public const FEE_RATE = 0.05;          // service fee 5%
    public const RESERVATION_SECONDS = 30; // masa berlaku reservasi

    /**
     * Booking PENDING yang lewat payment_expired_at -> EXPIRED,
     * lalu kuota tiketnya dikembalikan. Aman dipanggil berulang kali.
     */
    public static function expireOverdue(): int
    {
        $now = now()->utc()->format('Y-m-d H:i:s');

        $due = fn () => Booking::where('payment_status', 'PENDING')->where('payment_expired_at', '<=', $now);

        if (! $due()->exists()) {
            return 0;
        }

        return DB::transaction(function () use ($due) {
            $count = 0;

            foreach ($due()->lockForUpdate()->get() as $booking) {
                $booking->update(['payment_status' => 'EXPIRED']);
                FixtureTicket::where('id', $booking->fixture_ticket_id)
                    ->increment('remaining_quota', $booking->quantity);
                $count++;
            }

            return $count;
        });
    }
}
```

## Middleware expiry lazy
`backend/app/Http/Middleware/ExpirePendingBookings.php`

```php
<?php

namespace App\Http\Middleware;

use App\Services\BookingService;
use Closure;
use Illuminate\Http\Request;

class ExpirePendingBookings
{
    public function handle(Request $request, Closure $next)
    {
        BookingService::expireOverdue();

        return $next($request);
    }
}
```

## Webhook payment paid
`backend/app/Http/Controllers/Api/WebhookController.php`

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\Present;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebhookController extends Controller
{
    public function paid(Request $request)
    {
        $data = $request->validate([
            'booking_reference' => 'required|string|exists:bookings,booking_reference',
            'payment_method' => 'required|string|max:255',
            'payment_paid_at' => 'required|date_format:Y-m-d H:i:s',
        ]);

        $result = DB::transaction(function () use ($data) {
            $booking = Booking::where('booking_reference', $data['booking_reference'])->lockForUpdate()->first();

            if ($booking->payment_status === 'EXPIRED') {
                return ['error' => 'Booking has expired'];
            }

            if ($booking->payment_status === 'PENDING') {
                $booking->update([
                    'payment_status' => 'PAID',
                    'payment_method' => $data['payment_method'],
                    // input Asia/Jakarta -> simpan UTC
                    'payment_paid_at' => Carbon::createFromFormat('Y-m-d H:i:s', $data['payment_paid_at'], Present::TZ)->utc(),
                ]);
            }

            return ['booking' => $booking->fresh()];
        });

        if (isset($result['error'])) {
            return response()->json(['status' => 'error', 'message' => $result['error']], 409);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Webhook triggered successfully',
            'data' => ['booking' => Present::booking($result['booking'])],
        ]);
    }
}
```

## Auth API (register / login / logout)
`backend/app/Http/Controllers/Api/AuthController.php`

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string', // spek menulis "unique" untuk password — itu salah ketik, tidak diterapkan
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Registration successfully',
            'data' => [
                'user' => $user->toArray() + ['token' => $user->createToken('auth')->plainTextToken],
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['status' => 'error', 'message' => 'Email or password incorrect'], 401);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Logged in successfully',
            'data' => [
                'user' => $user->toArray() + ['token' => $user->createToken('auth')->plainTextToken],
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => 'success', 'message' => 'Logout successfully']);
    }
}
```

## Fixtures API
`backend/app/Http/Controllers/Api/FixtureController.php`

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fixture;
use App\Support\Present;

class FixtureController extends Controller
{
    public function index()
    {
        $fixtures = Fixture::with(['homeTeam', 'awayTeam', 'stadium'])
            ->orderBy('match_datetime')
            ->orderBy('id')
            ->get()
            ->map(fn ($f) => Present::fixture($f))
            ->values();

        return response()->json([
            'status' => 'success',
            'message' => 'Fixtures retrieved successfully',
            'data' => ['fixtures' => $fixtures],
        ]);
    }

    public function show(int $fixture)
    {
        $fixture = Fixture::with(['homeTeam', 'awayTeam', 'stadium', 'fixtureTickets.stadiumSection'])->find($fixture);

        if (! $fixture) {
            return response()->json(['status' => 'error', 'message' => 'Fixture not found'], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Fixture details retrieved successfully',
            'data' => ['fixture' => Present::fixtureDetail($fixture)],
        ]);
    }
}
```

## Format JSON + konversi UTC → Asia/Jakarta
`backend/app/Support/Present.php`

```php
<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Fixture;
use App\Models\FixtureTicket;
use Carbon\Carbon;

/**
 * Semua format JSON API ada di sini supaya sesuai spesifikasi soal.
 * DB menyimpan waktu dalam UTC; API menampilkan match_datetime,
 * payment_expired_at & payment_paid_at dalam Asia/Jakarta (UTC+7).
 */
class Present
{
    public const TZ = 'Asia/Jakarta';

    /** UTC (dari DB) -> "Y-m-d H:i:s" Asia/Jakarta */
    public static function jakarta($value): ?string
    {
        if ($value === null) {
            return null;
        }

        return Carbon::parse($value, 'UTC')->setTimezone(self::TZ)->format('Y-m-d H:i:s');
    }

    /** UTC -> "2026-07-21T11:00:39.000000Z" */
    public static function isoZ($value): ?string
    {
        if ($value === null) {
            return null;
        }

        return Carbon::parse($value, 'UTC')->utc()->format('Y-m-d\TH:i:s.u\Z');
    }

    /** 14000.0 -> 14000 */
    public static function num($v)
    {
        if ($v === null) {
            return null;
        }

        return floor($v) == $v ? (int) $v : (float) $v;
    }

    public static function team($t): array
    {
        return ['id' => $t->id, 'name' => $t->name, 'code' => $t->code, 'flag' => $t->flag];
    }

    public static function stadium($s): array
    {
        return ['id' => $s->id, 'name' => $s->name, 'city' => $s->city, 'capacity' => $s->capacity];
    }

    public static function fixture(Fixture $f): array
    {
        return [
            'id' => $f->id,
            'stage' => $f->stage,
            'match_datetime' => self::jakarta($f->getRawOriginal('match_datetime')),
            'home_team' => self::team($f->homeTeam),
            'away_team' => self::team($f->awayTeam),
            'stadium' => self::stadium($f->stadium),
        ];
    }

    public static function fixtureTicket(FixtureTicket $t): array
    {
        $out = [
            'id' => $t->id,
            'currency' => $t->currency,
            'price' => self::num($t->price),
            'quota' => $t->quota,
            'remaining_quota' => $t->remaining_quota,
        ];
        if ($t->relationLoaded('stadiumSection')) {
            $s = $t->stadiumSection;
            $out['stadium_section'] = ['id' => $s->id, 'name' => $s->name, 'capacity' => $s->capacity];
        }

        return $out;
    }

    public static function fixtureDetail(Fixture $f): array
    {
        $data = self::fixture($f);
        $data['fixture_tickets'] = $f->fixtureTickets->map(fn ($t) => self::fixtureTicket($t))->values()->all();

        return $data;
    }

    /** Bentuk booking untuk GET /bookings, GET /bookings/:id dan webhook. */
    public static function booking(Booking $b, bool $withTicket = false): array
    {
        $out = [
            'id' => $b->id,
            'fixture_ticket_id' => $b->fixture_ticket_id,
            'booking_reference' => $b->booking_reference,
            'currency' => $b->currency,
            'quantity' => $b->quantity,
            'subtotal_amount' => self::num($b->subtotal_amount),
            'service_fee' => self::num($b->service_fee),
            'total_amount' => self::num($b->total_amount),
            'payment_status' => $b->payment_status,
            'payment_expired_at' => self::jakarta($b->getRawOriginal('payment_expired_at')),
            'payment_paid_at' => self::jakarta($b->getRawOriginal('payment_paid_at')),
            'payment_method' => $b->payment_method,
            'created_at' => self::isoZ($b->getRawOriginal('created_at')),
        ];

        if ($withTicket) {
            $t = $b->fixtureTicket;
            $ticket = self::fixtureTicket($t);
            $ticket['fixture'] = self::fixture($t->fixture);
            $ticket['stadium_section'] = [
                'id' => $t->stadiumSection->id,
                'name' => $t->stadiumSection->name,
                'capacity' => $t->stadiumSection->capacity,
            ];
            $out['fixture_ticket'] = $ticket;
        }

        return $out;
    }

    /** Respons POST /bookings (payment_expired_at berformat ISO Z). */
    public static function createdBooking(Booking $b): array
    {
        return [
            'id' => $b->id,
            'booking_reference' => $b->booking_reference,
            'subtotal_amount' => self::num($b->subtotal_amount),
            'service_fee' => self::num($b->service_fee),
            'total_amount' => self::num($b->total_amount),
            'quantity' => $b->quantity,
            'fixture_ticket_id' => $b->fixture_ticket_id,
            'payment_status' => $b->payment_status,
            'payment_expired_at' => self::isoZ($b->getRawOriginal('payment_expired_at')),
            'created_at' => self::isoZ($b->getRawOriginal('created_at')),
        ];
    }
}
```

## Admin controller (session, dashboard, fixtures, stadiums, teams)
`backend/app/Http/Controllers/Admin/AdminController.php`

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Fixture;
use App\Models\FixtureTicket;
use App\Models\Stadium;
use App\Models\Team;
use App\Support\Present;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    private const MATCH_MINUTES = 120; // asumsi durasi pertandingan untuk status Ongoing

    public function loginForm()
    {
        if (Auth::check() && (int) Auth::user()->is_admin === 1) {
            return redirect('/dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        // hanya is_admin = 1 yang boleh masuk
        if (Auth::attempt($cred + ['is_admin' => 1])) {
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        return back()->withInput($request->only('email'))->with('error', 'Email or password incorrect');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function dashboard()
    {
        $fmt = fn ($n) => number_format((float) $n, 0, ',', '.');

        return view('admin.dashboard', [
            'paidTickets' => $fmt(Booking::where('payment_status', 'PAID')->sum('quantity')),
            'remainingQuota' => $fmt(FixtureTicket::sum('remaining_quota')),
            'revenue' => '$ '.$fmt(Booking::where('payment_status', 'PAID')->sum('total_amount')),
        ]);
    }

    public function fixtures()
    {
        $now = now()->utc();

        $fixtures = Fixture::with(['homeTeam', 'awayTeam', 'stadium', 'fixtureTickets.stadiumSection'])
            ->orderBy('match_datetime')
            ->orderBy('id')
            ->get()
            ->map(function ($f) use ($now) {
                $start = Carbon::parse($f->getRawOriginal('match_datetime'), 'UTC');
                $status = $now->lt($start)
                    ? 'Upcoming'
                    : ($now->lt($start->copy()->addMinutes(self::MATCH_MINUTES)) ? 'Ongoing' : 'Finished');

                return (object) [
                    'stage' => $f->stage,
                    'home' => $f->homeTeam,
                    'away' => $f->awayTeam,
                    'stadium' => $f->stadium->name,
                    'datetime' => Present::jakarta($f->getRawOriginal('match_datetime')),
                    'status' => $status,
                    'tickets' => $f->fixtureTickets,
                ];
            });

        return view('admin.fixtures', compact('fixtures'));
    }

    public function stadiums()
    {
        return view('admin.stadiums', [
            'stadiums' => Stadium::with('sections')->orderBy('name')->get(),
        ]);
    }

    public function teams()
    {
        return view('admin.teams', ['teams' => Team::orderBy('name')->get()]);
    }
}
```

## Middleware admin (is_admin = 1)
`backend/app/Http/Middleware/EnsureAdmin.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('web')->user();

        if (! $user || (int) $user->is_admin !== 1) {
            Auth::guard('web')->logout();

            return redirect('/login');
        }

        return $next($request);
    }
}
```

## Frontend — API client
`frontend/src/api.js`

```js
const BASE = import.meta.env.VITE_API_URL || "http://localhost:9000/api";

export const getToken = () => localStorage.getItem("token");
export const getUser = () => {
  try { return JSON.parse(localStorage.getItem("user")); } catch { return null; }
};
export const saveSession = (user) => {
  localStorage.setItem("token", user.token);
  localStorage.setItem("user", JSON.stringify({ id: user.id, name: user.name, email: user.email }));
};
export const clearSession = () => {
  localStorage.removeItem("token");
  localStorage.removeItem("user");
};

export class ApiError extends Error {
  constructor(status, body) {
    super(body?.message || "Request failed");
    this.status = status;
    this.errors = body?.errors || {};
  }
}

export async function api(path, { method = "GET", body } = {}) {
  const headers = { Accept: "application/json" };
  if (body) headers["Content-Type"] = "application/json";
  const token = getToken();
  if (token) headers.Authorization = `Bearer ${token}`;

  let res;
  try {
    res = await fetch(BASE + path, { method, headers, body: body ? JSON.stringify(body) : undefined });
  } catch {
    throw new ApiError(0, { message: "Cannot reach the server" });
  }
  const json = await res.json().catch(() => ({}));
  if (!res.ok) {
    if (res.status === 401 && token) clearSession(); // token kadaluarsa/tidak valid
    throw new ApiError(res.status, json);
  }
  return json.data;
}
```

## Frontend — format tanggal / mata uang / angka
`frontend/src/utils/format.js`

```js
import { formatCurrency } from "./currency.js";
import { formatNumber } from "./number.js";

const LOCALE = "en-US";

// Utils bawaan media memakai locale id-ID (bulan "Juli", "USD 1.000").
// Template soal memakai English ("July", "USD 1,000"), jadi locale diganti en-US.
export const money = (value, currency = "USD") => formatCurrency(value, { locale: LOCALE, currency });
export const num = (value) => formatNumber(value, { locale: LOCALE });

/**
 * "June 28, 2026 at 12:00 PM"
 * - "2026-06-11 13:00:00"        -> waktu dinding Asia/Jakarta, ditampilkan apa adanya
 * - "2026-07-21T11:00:39.000Z"   -> UTC, dikonversi ke Asia/Jakarta
 */
export function dateTime(value) {
  if (!value) return "-";
  const hasZone = /Z$|[+-]\d{2}:?\d{2}$/.test(value);
  const d = new Date(hasZone ? value : value.replace(" ", "T") + "Z");
  if (isNaN(d.getTime())) return "-";

  const p = Object.fromEntries(
    new Intl.DateTimeFormat(LOCALE, {
      timeZone: hasZone ? "Asia/Jakarta" : "UTC",
      year: "numeric",
      month: "long",
      day: "numeric",
      hour: "2-digit",
      minute: "2-digit",
      hour12: true,
    })
      .formatToParts(d)
      .map((x) => [x.type, x.value])
  );
  return `${p.month} ${p.day}, ${p.year} at ${p.hour}:${p.minute} ${p.dayPeriod}`;
}

/** "2026-07-21 18:01:09" (Asia/Jakarta) -> ISO dengan offset, aman untuk useCountdown */
export const jakartaToIso = (v) => (v ? v.replace(" ", "T") + "+07:00" : v);

/** waktu sekarang "Y-m-d H:i:s" Asia/Jakarta (untuk simulator pembayaran) */
export function nowJakarta() {
  const p = Object.fromEntries(
    new Intl.DateTimeFormat("en-CA", {
      timeZone: "Asia/Jakarta",
      year: "numeric", month: "2-digit", day: "2-digit",
      hour: "2-digit", minute: "2-digit", second: "2-digit", hourCycle: "h23",
    }).formatToParts(new Date()).map((x) => [x.type, x.value])
  );
  return `${p.year}-${p.month}-${p.day} ${p.hour}:${p.minute}:${p.second}`;
}
```

## Frontend — routing & proteksi halaman
`frontend/src/App.jsx`

```jsx
import { Navigate, Route, Routes } from "react-router-dom";
import Layout from "./components/Layout.jsx";
import Protected from "./components/Protected.jsx";
import FixtureList from "./pages/FixtureList.jsx";
import FixtureDetail from "./pages/FixtureDetail.jsx";
import BookTicket from "./pages/BookTicket.jsx";
import BookingDetail from "./pages/BookingDetail.jsx";
import MyBookings from "./pages/MyBookings.jsx";
import Login from "./pages/Login.jsx";
import Register from "./pages/Register.jsx";

export default function App() {
  return (
    <Routes>
      <Route element={<Layout />}>
        <Route path="/" element={<FixtureList />} />
        <Route path="/login" element={<Login />} />
        <Route path="/register" element={<Register />} />
        <Route path="/fixture/:fixtureId" element={<FixtureDetail />} />
        <Route path="/fixture/:fixtureId/book" element={<Protected><BookTicket /></Protected>} />
        <Route path="/my-bookings" element={<Protected><MyBookings /></Protected>} />
        <Route path="/my-bookings/:bookingId" element={<Protected><BookingDetail /></Protected>} />
        <Route path="*" element={<Navigate to="/" replace />} />
      </Route>
    </Routes>
  );
}
```

## Frontend — halaman booking detail (countdown + simulator bayar)
`frontend/src/pages/BookingDetail.jsx`

```jsx
import { useState } from "react";
import { Link, useParams } from "react-router-dom";
import { api } from "../api";
import { useFetch } from "../hooks/useFetch";
import { useCountdown } from "../hooks/useCountdown";
import { ErrorBox, Loading, statusClass } from "../components/Status.jsx";
import { dateTime, jakartaToIso, money, nowJakarta } from "../utils/format.js";

/** Countdown reservasi (hanya dirender saat PENDING). */
function Countdown({ dueAt, onTimeout }) {
  const { minute, second, hour, isExpired } = useCountdown(jakartaToIso(dueAt), { onTimeout });
  return (
    <div className="rounded-lg bg-amber/10 px-4 py-3 text-sm text-amber-dark" data-testid="payment-countdown">
      {isExpired ? "Reservation expired" : "Complete payment within"}{" "}
      <span className="font-mono font-bold">{Number(hour) > 0 ? `${hour}:` : ""}{minute}:{second}</span>
    </div>
  );
}

export default function BookingDetail() {
  const { bookingId } = useParams();
  const { data, error, loading, reload } = useFetch(`/bookings/${bookingId}`);
  const [paying, setPaying] = useState(false);
  const [payError, setPayError] = useState("");
  const b = data?.booking;

  // Payment gateway simulator: memanggil webhook seperti yang dilakukan simulator asli.
  const pay = async () => {
    setPaying(true);
    setPayError("");
    try {
      await api("/webhook/payment/paid", {
        method: "POST",
        body: { booking_reference: b.booking_reference, payment_method: "QR", payment_paid_at: nowJakarta() },
      });
    } catch (e) {
      setPayError(e.message);
    } finally {
      setPaying(false);
      reload();
    }
  };

  const t = b?.fixture_ticket;
  const f = t?.fixture;

  return (
    <section id="booking-confirmation-panel" className="space-y-6">
      <div>
        <Link data-testid="back" to="/my-bookings" className="hover:underline">← My bookings</Link>
      </div>

      {loading && <Loading />}
      {error && <ErrorBox message={error} retry={reload} />}

      {b && (
        <div className="rounded-card border border-chalkline bg-white shadow-ticket overflow-hidden">
          <div className="p-6 sm:p-8">
            <div className="flex items-start justify-between gap-4 mb-6">
              <div>
                <p className="font-display text-2xl text-ink" data-testid="fixture-name">{f.home_team.flag} {f.home_team.name} vs {f.away_team.name} {f.away_team.flag}</p>
                <p className="text-sm text-ink/60 mt-0.5" data-testid="fixture-meta">{f.stadium.name} · {dateTime(f.match_datetime)}</p>
              </div>
              <div className="flex flex-col items-end gap-1.5">
                <span className={`inline-flex items-center rounded-full text-xs font-semibold px-2.5 py-1 ${statusClass(b.payment_status)}`} data-testid="payment-status">{b.payment_status}</span>
              </div>
            </div>

            {b.payment_status === "PENDING" && (
              <div className="mb-6 space-y-3">
                <Countdown dueAt={b.payment_expired_at} onTimeout={reload} />
                <button type="button" onClick={pay} disabled={paying} data-testid="simulate-payment"
                  className="rounded-lg bg-amber px-4 py-2.5 text-sm font-semibold text-ink hover:bg-amber-dark transition-colors disabled:opacity-60">
                  {paying ? "Processing…" : "Pay now (payment simulator)"}
                </button>
                {payError && <p className="text-sm text-alert" role="alert">{payError}</p>}
              </div>
            )}

            <dl className="grid grid-cols-2 gap-y-3 text-sm">
              <dt className="text-ink/50">Booking reference</dt>
              <dd className="text-right font-mono font-semibold" data-testid="booking-reference">{b.booking_reference}</dd>
              <dt className="text-ink/50">Section</dt>
              <dd className="text-right" data-testid="section-name">{t.stadium_section.name}</dd>
              <dt className="text-ink/50">Quantity</dt>
              <dd className="text-right" data-testid="quantity">{b.quantity} {b.quantity === 1 ? "ticket" : "tickets"}</dd>
              <dt className="text-ink/50">Booked on</dt>
              <dd className="text-right" data-testid="booking-date">{dateTime(b.created_at)}</dd>
            </dl>
          </div>

          <div className="ticket-perforation mx-6 sm:mx-8"></div>

          <div className="p-6 sm:p-8 pt-5">
            <div className="flex items-center justify-between mb-3">
              <p className="text-sm font-semibold text-ink/70">Subtotal</p>
              <p className="font-mono font-bold text-pitch" data-testid="subtotal-amount">{money(b.subtotal_amount, b.currency)}</p>
            </div>
            <div className="flex items-center justify-between">
              <p className="text-sm font-semibold text-ink/70">Service Fee (5%)</p>
              <p className="font-mono font-bold text-pitch" data-testid="service-fee">{money(b.service_fee, b.currency)}</p>
            </div>
            <div className="flex items-center justify-between mb-5 mt-4 pt-4 border-t">
              <p className="text-xl font-semibold text-ink/70">Total</p>
              <p className="font-mono text-2xl font-bold text-pitch" data-testid="total-amount">{money(b.total_amount, b.currency)}</p>
            </div>
            <div className="barcode rounded mt-8" aria-hidden="true"></div>
          </div>
        </div>
      )}
    </section>
  );
}
```

## Frontend — form booking (hitung subtotal/fee/total)
`frontend/src/pages/BookTicket.jsx`

```jsx
import { useEffect, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";
import { api } from "../api";
import { useFetch } from "../hooks/useFetch";
import { ErrorBox, Loading } from "../components/Status.jsx";
import { dateTime, money, num } from "../utils/format.js";

const FEE_RATE = 0.05;

export default function BookTicket() {
  const { fixtureId } = useParams();
  const navigate = useNavigate();
  const { data, error, loading, reload } = useFetch(`/fixtures/${fixtureId}`);
  const f = data?.fixture;

  const [ticketId, setTicketId] = useState("");
  const [quantity, setQuantity] = useState(1);
  const [busy, setBusy] = useState(false);
  const [submitError, setSubmitError] = useState("");

  // pilih section pertama yang masih tersedia
  useEffect(() => {
    if (f && !ticketId) {
      const first = f.fixture_tickets.find((t) => t.remaining_quota > 0) || f.fixture_tickets[0];
      if (first) setTicketId(String(first.id));
    }
  }, [f, ticketId]);

  const ticket = f?.fixture_tickets.find((t) => String(t.id) === ticketId);
  const qty = Math.max(1, Number(quantity) || 1);
  const subtotal = (ticket?.price || 0) * qty;
  const fee = subtotal * FEE_RATE;
  const total = subtotal + fee;
  const cur = ticket?.currency || "USD";

  const submit = async (e) => {
    e.preventDefault();
    if (!ticket) return;
    setBusy(true);
    setSubmitError("");
    try {
      const res = await api("/bookings", { method: "POST", body: { fixture_ticket_id: ticket.id, quantity: qty } });
      navigate(`/my-bookings/${res.booking.id}`);
    } catch (err) {
      setSubmitError(err.message);
      reload();
    } finally {
      setBusy(false);
    }
  };

  const ctl = "w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors";

  return (
    <section id="booking-form-panel" data-state="selecting" className="space-y-6">
      <h1 className="font-display text-4xl text-pitch">Select your ticket</h1>
      {loading && <Loading />}
      {error && <ErrorBox message={error} retry={reload} />}

      {f && (
        <>
          <div className="rounded-card border border-chalkline bg-white p-4 flex items-center justify-between gap-4 text-sm">
            <div>
              <p className="font-display text-lg text-ink" data-testid="team">{f.home_team.flag} {f.home_team.name} vs {f.away_team.name} {f.away_team.flag}</p>
              <p className="text-ink/60" data-testid="fixture-meta">{f.stadium.name} · {dateTime(f.match_datetime)}</p>
            </div>
          </div>

          {submitError && (
            <div className="rounded-card border border-alert/30 bg-alert/5 px-4 py-3 text-sm text-alert" role="alert" data-testid="booking-error">{submitError}</div>
          )}

          <form id="booking-form" onSubmit={submit} className="rounded-card border border-chalkline bg-white shadow-ticket p-6 sm:p-8 space-y-6">
            <div>
              <label htmlFor="section" className="block text-sm font-semibold text-ink mb-1.5">Ticket section</label>
              <select id="section" name="section" data-testid="select-ticket" className={ctl} value={ticketId} onChange={(e) => setTicketId(e.target.value)}>
                {f.fixture_tickets.map((t) => (
                  <option key={t.id} value={t.id} data-price={t.price}>
                    {t.stadium_section.name} — {money(t.price, t.currency)} ({num(t.remaining_quota)} left)
                  </option>
                ))}
              </select>
            </div>

            <div>
              <label htmlFor="quantity" className="block text-sm font-semibold text-ink mb-1.5">Number of tickets</label>
              <div className="flex items-center gap-3">
                <button type="button" id="qty-decrease" aria-label="Decrease quantity" data-testid="qty-decrease"
                  onClick={() => setQuantity(Math.max(1, qty - 1))}
                  className="h-10 w-10 rounded-lg border border-chalkline text-lg font-semibold text-pitch hover:bg-chalkline/40 transition-colors">−</button>
                <input id="quantity" name="quantity" type="number" min="1" data-testid="quantity" value={quantity}
                  onChange={(e) => setQuantity(e.target.value)}
                  className="w-20 text-center rounded-lg border border-chalkline bg-floodlight px-3 py-2.5 text-sm font-mono focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors" />
                <button type="button" id="qty-increase" aria-label="Increase quantity" data-testid="qty-increase"
                  onClick={() => setQuantity(qty + 1)}
                  className="h-10 w-10 rounded-lg border border-chalkline text-lg font-semibold text-pitch hover:bg-chalkline/40 transition-colors">+</button>
              </div>
            </div>

            <div className="ticket-perforation pt-8 pb-2 space-y-3">
              <div className="flex items-center justify-between">
                <p className="text-sm font-semibold text-ink/70">Subtotal</p>
                <p className="font-mono font-bold text-pitch" id="subtotal" data-testid="subtotal">{money(subtotal, cur)}</p>
              </div>
              <div className="flex items-center justify-between">
                <p className="text-sm font-semibold text-ink/70">Service Fee (5%)</p>
                <p className="font-mono font-bold text-pitch" id="service-fee" data-testid="service-fee">{money(fee, cur)}</p>
              </div>
              <div className="flex items-center justify-between pt-3 mt-3 border-t">
                <p className="text-xl font-semibold text-ink/70">Total</p>
                <p className="font-mono text-2xl font-bold text-pitch" id="total" data-testid="total">{money(total, cur)}</p>
              </div>
            </div>

            <button type="submit" id="booking-submit" data-testid="booking-submit" disabled={busy || !ticket}
              className="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-pitch px-4 py-3 text-sm font-semibold text-floodlight hover:bg-pitch-light transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
              <span>{busy ? "Booking…" : "Confirm booking"}</span>
            </button>
          </form>
        </>
      )}
    </section>
  );
}
```
