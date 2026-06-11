@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-5">
        <h2 class="fw-bold">Tambah Pembayaran</h2>
        <p class="text-muted mb-4">Pilih reservasi yang ingin dibayar.</p>

        <form action="/payments" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Reservasi</label>
                <select name="reservation_id" class="form-control" required>
                    @foreach($reservations as $reservation)
                        <option value="{{ $reservation->id }}">
                            {{ $reservation->guest->name }}
                            -
                            {{ $reservation->room->room_type }}
                            -
                            Rp {{ number_format($reservation->total_price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Metode Pembayaran</label>
                <select name="method" class="form-control" required>
                    <option value="cash">Cash</option>
                    <option value="transfer">Transfer</option>
                    <option value="qris">QRIS</option>
                </select>
            </div>

            <button class="btn text-white" style="background:#d4af37;">
                Bayar Sekarang
            </button>

            <a href="/payments" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection