<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('reservation.guest', 'reservation.room')->latest()->get();

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $reservations = Reservation::with(['guest', 'room'])
            ->whereDoesntHave('payment')
            ->get();

        return view('payments.create', compact('reservations'));
    }

    public function store(Request $request)
    {
        $reservation = Reservation::findOrFail($request->reservation_id);

        Payment::create([
            'reservation_id' => $reservation->id,
            'amount' => $reservation->total_price,
            'method' => $request->method,
            'status' => 'paid',
            'payment_date' => now(),
        ]);

        $reservation->update([
            'status' => 'confirmed'
        ]);

        return redirect('/payments')->with('success', 'Pembayaran berhasil dibuat');
    }

    public function show(Payment $payment)
    {
        $payment->load('reservation.guest', 'reservation.room');

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        return redirect('/payments');
    }

    public function update(Request $request, Payment $payment)
    {
        return redirect('/payments');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect('/payments')->with('success', 'Pembayaran berhasil dihapus');
    }
}