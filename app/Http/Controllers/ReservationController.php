<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Guest;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['room','guest'])->latest()->get();

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $rooms = Room::where('status','available')->get();
        $guests = Guest::all();

        return view('reservations.create', compact('rooms','guests'));
    }

    public function store(Request $request)
    {
        $room = Room::findOrFail($request->room_id);

        $days = max(
            1,
            \Carbon\Carbon::parse($request->check_in)
                ->diffInDays(
                    \Carbon\Carbon::parse($request->check_out)
                )
        );

        $total = $days * $room->price_per_night;

        Reservation::create([
            'user_id' => 1,
            'room_id' => $request->room_id,
            'guest_id' => $request->guest_id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'total_price' => $total,
            'status' => 'confirmed'
        ]);

        $room->update([
            'status' => 'booked'
        ]);

        return redirect('/reservations');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Reservation $reservation)
    {
        //
    }

    public function update(Request $request, Reservation $reservation)
    {
        //
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect('/reservations');
    }
}