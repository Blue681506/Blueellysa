<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalRooms' => Room::count(),
            'availableRooms' => Room::where('status', 'available')->count(),
            'bookedRooms' => Room::where('status', 'booked')->count(),
            'totalGuests' => Guest::count(),
            'totalReservations' => Reservation::count(),
            'activeReservations' => Reservation::where('status', 'confirmed')->count(),
            'totalPayments' => Payment::where('status', 'paid')->sum('amount'),
            'latestReservations' => Reservation::with(['guest', 'room'])->latest()->take(5)->get(),
        ]);
    }
}