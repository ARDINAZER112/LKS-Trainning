<?php

namespace App\Support;

use Carbon\Carbon;

class Present
{
    public static function jkt($v){
        return $v ? Carbon::parse($v, 'UTC')->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s') : null;
    }

    public static function iso($v){
        return $v ? Carbon::parse($v,'UTC')->format('Y-m-d\TH:i:s.u\Z') : null;
    }
    public static function n($v){
        return (float) $v == (int) $v ? (int) $v : (float) $v;
    }
    public static function fixture($f){
        return [
            'id' => $f->id,
            'stage' => $f->stage,
            'match_datetime' => self::jkt($f->getRawOriginal('match_datetime')),
            'home_team' => $f->homeTeam->only(['id', 'name', 'code', 'flag']),
            'away_team' => $f->awayTeam->only(['id', 'name', 'code', 'flag']),
            'stadium' => $f->stadium->only(['id', 'name', 'city', 'capacity']),
        ];
    }
    public static function ticket($t){
        return [
            'id'=> $t->id,
            'currency' => $t->currency,
            'price' => self::n($t->price),
            'quota' => $t->quota,
            'remaining_quota' => $t->remaining_quota,
            'stadium_section' => $t->stadiumSection->ony(['id', 'name', 'capacity']),
        ];
    }
    public static function booking($b, $full = false){
        $out = [
            'id'=> $b->id,
            'fixture_ticket_id' => $b->fixture_ticket_id,
            'booking_reference' => $b->booking_reference,
            'currency' => $b->currency,
            'quantity' => $b->quantity,
            'subtotal_amount' => self::n($b->subtotal_amount),
            'service_fee' => self::n($b->service_fee),
            'total_amount' => self::n($b->total_amount),
            'payment_status' => $b->payment_status,
            'payment_expired_at' => self::jkt($b->getRawOriginal('payment_expired_at')),
            'payment_paid_at' => self::jkt($b->getRawOriginal('payment_paid_at')),
            'payment_method' => $b->payment_method,
            'created_at' => self::iso($b->getRawOriginal('created_at')),
        ];

        if ($full) {
            $t = $b->fixtureTicket;
            $out['fixture_ticket'] = self::ticket($t) + ['fixture' => self::fixture($t->fixture)];
        }

        return $out;
    }
}
