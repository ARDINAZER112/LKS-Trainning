<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Fixture;
use App\Models\FixtureTicket;
use App\Models\Stadium;
use App\Models\StadiumSection;
use App\Models\Team;
use Carbon\Carbon;
use DateTimeInterface;

class Transformer
{
    public const TZ = 'Asia/Jakarta';

    /** 2800.0 -> 2800 (JSON integer) */
    public static function num($value)
    {
        if ($value === null) {
            return null;
        }
        $f = (float) $value;

        return floor($f) == $f ? (int) $f : $f;
    }

    private static function carbon($value): Carbon
    {
        return $value instanceof DateTimeInterface
            ? Carbon::instance($value)
            : Carbon::parse($value, 'UTC');
    }

    /** "2026-06-11 13:00:00" (Asia/Jakarta) */
    public static function jakarta($value): ?string
    {
        if ($value === null) {
            return null;
        }

        return self::carbon($value)->copy()->setTimezone(self::TZ)->format('Y-m-d H:i:s');
    }

    /** "2026-07-21T10:53:14.000000Z" (UTC) */
    public static function iso($value): ?string
    {
        if ($value === null) {
            return null;
        }

        return self::carbon($value)->copy()->setTimezone('UTC')->format('Y-m-d\TH:i:s.u\Z');
    }

    public static function team(Team $t): array
    {
        return ['id' => $t->id, 'name' => $t->name, 'code' => $t->code, 'flag' => $t->flag];
    }

    public static function stadium(Stadium $s): array
    {
        return ['id' => $s->id, 'name' => $s->name, 'city' => $s->city, 'capacity' => $s->capacity];
    }

    public static function section(StadiumSection $s): array
    {
        return ['id' => $s->id, 'name' => $s->name, 'capacity' => $s->capacity];
    }

    public static function fixtureTicket(FixtureTicket $t): array
    {
        return [
            'id' => $t->id,
            'currency' => $t->currency,
            'price' => self::num($t->price),
            'quota' => $t->quota,
            'remaining_quota' => $t->remaining_quota,
            'stadium_section' => self::section($t->stadiumSection),
        ];
    }

    public static function fixture(Fixture $f): array
    {
        return [
            'id' => $f->id,
            'stage' => $f->stage,
            'match_datetime' => self::jakarta($f->match_datetime),
            'home_team' => self::team($f->homeTeam),
            'away_team' => self::team($f->awayTeam),
            'stadium' => self::stadium($f->stadium),
        ];
    }

    public static function fixtureDetail(Fixture $f): array
    {
        $data = [
            'id' => $f->id,
            'stage' => $f->stage,
            'match_datetime' => self::jakarta($f->match_datetime),
            'fixture_tickets' => $f->fixtureTickets->map(fn ($t) => self::fixtureTicket($t))->values()->all(),
        ];

        return $data + [
            'home_team' => self::team($f->homeTeam),
            'away_team' => self::team($f->awayTeam),
            'stadium' => self::stadium($f->stadium),
        ];
    }

    public static function booking(Booking $b, bool $withTicket = false): array
    {
        $data = [
            'id' => $b->id,
            'fixture_ticket_id' => $b->fixture_ticket_id,
            'booking_reference' => $b->booking_reference,
            'currency' => $b->currency,
            'quantity' => $b->quantity,
            'subtotal_amount' => self::num($b->subtotal_amount),
            'service_fee' => self::num($b->service_fee),
            'total_amount' => self::num($b->total_amount),
            'payment_status' => $b->payment_status,
            'payment_expired_at' => self::jakarta($b->payment_expired_at),
            'payment_paid_at' => self::jakarta($b->payment_paid_at),
            'payment_method' => $b->payment_method,
            'created_at' => self::iso($b->created_at),
        ];

        if ($withTicket) {
            $t = $b->fixtureTicket;
            $data['fixture_ticket'] = [
                'id' => $t->id,
                'currency' => $t->currency,
                'price' => self::num($t->price),
                'quota' => $t->quota,
                'remaining_quota' => $t->remaining_quota,
                'fixture' => self::fixture($t->fixture),
                'stadium_section' => self::section($t->stadiumSection),
            ];
        }

        return $data;
    }
}
