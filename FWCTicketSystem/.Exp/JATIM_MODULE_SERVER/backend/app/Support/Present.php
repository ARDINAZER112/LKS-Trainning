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
