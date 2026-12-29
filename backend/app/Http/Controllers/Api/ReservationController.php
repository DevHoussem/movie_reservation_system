<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Showtime;
use App\Models\Reservation;
use App\Models\ReservationSeat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function availableSeats($showtimeId)
    {
        $showtime = Showtime::with('screen.seats')
            ->findOrFail($showtimeId);

        $reservedSeatIds = ReservationSeat::where('showtime_id', $showtimeId)
            ->pluck('seat_id');

        $seats = $showtime->screen->seats->map(function ($seat) use ($reservedSeatIds) {
            return [
                'id' => $seat->id,
                'row' => $seat->row,
                'number' => $seat->number,
                'type' => $seat->type,
                'status' => $reservedSeatIds->contains($seat->id)
                    ? 'reserved'
                    : 'available',
            ];
        });

        return response()->json([
            'success' => true,
            'showtime_id' => (int) $showtimeId,
            'seats' => $seats,
        ]);
    }
    public function store(Request $request)
{
    $validated = $request->validate([
        'showtime_id' => 'required|exists:showtimes,id',
        'seat_ids' => 'required|array|min:1',
        'seat_ids.*' => 'required|integer|distinct|exists:seats,id',
    ]);

    $reservation = DB::transaction(function () use ($request, $validated) {

        $showtime = Showtime::where('id', $validated['showtime_id'])
            ->where('status', 'scheduled')
            ->lockForUpdate()
            ->firstOrFail();

        $seats = \App\Models\Seat::whereIn('id', $validated['seat_ids'])
            ->where('screen_id', $showtime->screen_id)
            ->lockForUpdate()
            ->get();

        if ($seats->count() !== count($validated['seat_ids'])) {
            throw ValidationException::withMessages([
                'seat_ids' => 'Some selected seats do not belong to this showtime.',
            ]);
        }

        $alreadyReserved = ReservationSeat::where('showtime_id', $showtime->id)
            ->whereIn('seat_id', $validated['seat_ids'])
            ->exists();

        if ($alreadyReserved) {
            throw ValidationException::withMessages([
                'seat_ids' => 'One or more selected seats are already reserved.',
            ]);
        }

        $numberOfSeats = $seats->count();
        $totalPrice = $numberOfSeats * $showtime->price;

        $reservation = Reservation::create([
            'user_id' => $request->user()->id,
            'showtime_id' => $showtime->id,
            'booking_reference' => strtoupper(Str::random(10)),
            'number_of_seats' => $numberOfSeats,
            'total_price' => $totalPrice,
            'status' => 'confirmed',
        ]);

        foreach ($seats as $seat) {
            ReservationSeat::create([
                'reservation_id' => $reservation->id,
                'showtime_id' => $showtime->id,
                'seat_id' => $seat->id,
            ]);
        }

        return $reservation;
    });

    return response()->json([
        'success' => true,
        'message' => 'Reservation created successfully.',
        'reservation' => $reservation->load('reservationSeats.seat', 'showtime.movie'),
    ], 201);
}
    public function index(Request $request)
{
    $reservations = Reservation::with([
        'showtime.movie',
        'showtime.screen.cinema',
        'reservationSeats.seat',
    ])
    ->where('user_id', $request->user()->id)
    ->latest()
    ->get();

    return response()->json([
        'success' => true,
        'reservations' => $reservations,
    ]);
}
public function cancel(Request $request, $id)
{
    $reservation = Reservation::where('id', $id)
        ->where('user_id', $request->user()->id)
        ->firstOrFail();

    if ($reservation->status === 'cancelled') {
        return response()->json([
            'success' => false,
            'message' => 'This reservation is already cancelled.',
        ], 422);
    }

    DB::transaction(function () use ($reservation) {
        ReservationSeat::where('reservation_id', $reservation->id)
            ->delete();

        $reservation->update([
            'status' => 'cancelled',
        ]);
    });

    return response()->json([
        'success' => true,
        'message' => 'Reservation cancelled successfully.',
        'reservation' => $reservation->fresh(),
    ]);
}
}