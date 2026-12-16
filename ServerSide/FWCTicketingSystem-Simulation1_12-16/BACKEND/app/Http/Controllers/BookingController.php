<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
        public function index(Request $request)
        {
            $data = Booking::with(['bookings_reference'])
                ->orderBy('id')
                ->get();

            return response()->json([
                'status'  => 'success',
                'message' => 'Items retrieved successfully',
                'data'    => [
                    'booking' => [
                        ''
                    ]
                ],
            ], 200);
        }

        public function show($data)
        {
            $data->load(['booking_reference', 'payment_status' , 'payment_method']);

            return response()->json([
                'status'  => 'success',
                'message' => 'Item retrieved successfully',
                'data'    => ['item' => $data],
            ], 200);
        }

        // POST /items
        public function store(Request $request)
        {
            $data = $request->validate([
                'booking_reference' => 'required|exists:bookings, booking_reference',
                'payment_status'       => 'PENDING',
                'payment_method'        => 'required|string',
            ]);

            $book = Booking::create($data);

            return response()->json([
                'status'  => 'success',
                'message' => 'Item created successfully',
                'data'    => ['item' => $book],
            ], 201);
        }
    /**
     * Display a listing of the resource.
     */

    /**
     * Store a newly created resource in storage.
     */
    /**
     * Display the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        //
    }
}
