<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\Present;
use Carbon\Carbon;
use App\Models\Webhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebhookController extends Controller
{
    public function paid(Request $request){
        $data = $request->validate([
            'booking_reference' => 'required|string|exists:booking,booking_reference',
            'payment_method' => 'required|string|max:255',
            'payment_paid_at' => 'required|date_format:Y-m-d H:i:s',
        ]);

        $result = DB::transaction(function() use ($data) {
            $booking = Booking::where('booking_reference', $data['booking_reference'])->lockForUpdate()->first();

            if ($booking->payment_status === 'EXPIRED'){
                return ['error' => 'Booking has expired'];
            }

            if ($booking->payment_status === 'PENDING'){
                $booking->update([
                    'payment_status' => 'PAID',
                    'payment_method' => $data['payment_method'],
                    'payment_paid_at' => Carbon::createFromFormat('Y-m-d H:i:s', $data['payment_paid_at'], Present:TZ)->utc(),
                ]);
            }
            return response()->json([
                'status' => 'success',
                'message' => 'Webhook triggered successfully',
                'data' => [
                    'booking' => Present::booking($result['booking'])
                ],
            ], 200);
        });
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Webhook $webhook)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Webhook $webhook)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Webhook $webhook)
    {
        //
    }
}
