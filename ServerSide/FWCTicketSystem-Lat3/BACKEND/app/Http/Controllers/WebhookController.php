<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Webhook;
use App\Support\Present;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function paid(Request $request)
    {
        $data = $request->validate([
            'booking_reference' => 'required|string|exists:booking,booking_reference',
            'payment_method' => 'required|string',
            'payment_paid_at' => 'required|date_format:Y-m-d H:i:s',
        ]);

        $b = Booking::where('booking_reference', $data['booking_reference'])->first();

        if ($b->payment_status === 'EXPIRED') {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Booking has expired',
            ], 409);
        }

        if ($b->payment_status === 'PENDING') {
            $b->update([
                'payment_status' => 'PAID',
                'payment_method' => $data['payment_method'],
                'payment_paid_at' => Carbon::createFormFormat('Y-m-d H:i:s')
            ]);
        }

        return response()->json([
            'status'=> 'success',
            'message'=> 'Webhook triggered successfully',
            'data' => ['Booking' => Present::booking($b->fresh())],
            ],200);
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
