<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use App\Support\ApiResponse;
use App\Support\Transformer;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebhookController extends Controller
{
    use ApiResponse;

    public function paid(Request $request): JsonResponse
    {
        $data = $request->validate([
            'booking_reference' => ['required', 'string', 'exists:bookings,booking_reference'],
            'payment_method' => ['required', 'string', 'max:255'],
            'payment_paid_at' => ['required', 'date_format:Y-m-d H:i:s'],
        ]);

        BookingService::expirePending();

        $result = DB::transaction(function () use ($data) {
            $booking = Booking::where('booking_reference', $data['booking_reference'])
                ->lockForUpdate()
                ->first();

            if ($booking->payment_status === Booking::EXPIRED) {
                return $this->error('Booking has expired', 409);
            }

            if ($booking->payment_status === Booking::PENDING) {
                $booking->update([
                    'payment_status' => Booking::PAID,
                    'payment_method' => $data['payment_method'],
                    'payment_paid_at' => Carbon::createFromFormat('Y-m-d H:i:s', $data['payment_paid_at'], Transformer::TZ)->utc(),
                ]);
            }


            return $this->success('Webhook triggered successfully', [
                'booking' => Transformer::booking($booking->fresh()),
            ]);
        });

        return $result;
    }
}
