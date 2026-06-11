@extends('layouts.app')

@section('content')
<div class="lux-card p-5 mx-auto" style="max-width:850px;">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <div style="font-size:42px; color:#d4af37;">♛</div>
            <h2 class="fw-bold mb-0">BLUELLYSIA</h2>
            <p class="text-muted">Luxury Hotel Invoice</p>
        </div>

        <div class="text-end">
            <h5 class="fw-bold">INVOICE</h5>
            <p class="text-muted mb-1">#INV-{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}</p>
            <span class="badge bg-success px-3 py-2">PAID</span>
        </div>
    </div>

    <hr>

    <div class="row mb-4">
        <div class="col-md-6">
            <small class="text-muted">Ditagihkan Kepada</small>
            <h5 class="fw-bold">{{ $payment->reservation->guest->name }}</h5>
            <p class="mb-0">{{ $payment->reservation->guest->phone }}</p>
            <p class="text-muted">{{ $payment->reservation->guest->email }}</p>
        </div>

        <div class="col-md-6 text-md-end">
            <small class="text-muted">Tanggal Pembayaran</small>
            <h5 class="fw-bold">{{ $payment->payment_date }}</h5>
            <p class="text-muted">Metode: {{ strtoupper($payment->method) }}</p>
        </div>
    </div>

    <table class="table table-bordered align-middle">
        <thead style="background:#03172f; color:white;">
            <tr>
                <th>Kamar</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>
                    {{ $payment->reservation->room->room_number }}
                    -
                    {{ $payment->reservation->room->room_type }}
                </td>
                <td>{{ $payment->reservation->check_in }}</td>
                <td>{{ $payment->reservation->check_out }}</td>
                <td class="fw-bold">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="d-flex justify-content-end mt-4">
        <div style="width:300px;">
            <div class="d-flex justify-content-between">
                <span>Subtotal</span>
                <strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
            </div>

            <div class="d-flex justify-content-between mt-2">
                <span>Tax</span>
                <strong>Rp 0</strong>
            </div>

            <hr>

            <div class="d-flex justify-content-between">
                <h5>Total</h5>
                <h5 class="text-gold">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </h5>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <p class="text-muted">
            Thank you for choosing Bluellysia Luxury Hotel.
        </p>

        <a href="/payments" class="btn btn-secondary">Kembali</a>
        <button onclick="window.print()" class="gold-btn">
            Print Invoice
        </button>
    </div>
</div>
@endsection