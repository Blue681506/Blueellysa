@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="page-title">Reservasi Baru</h1>
    <p class="text-muted">Buat reservasi kamar untuk tamu hotel</p>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="lux-card p-4">
            <form action="/reservations" method="POST">
                @csrf

                <h5 class="fw-bold mb-3">Data Tamu</h5>
                <div class="mb-4">
                    <label class="form-label">Pilih Tamu</label>
                    <select name="guest_id" class="form-control rounded-3" required>
                        @foreach($guests as $guest)
                            <option value="{{ $guest->id }}">
                                {{ $guest->name }} - {{ $guest->phone }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <h5 class="fw-bold mb-3">Data Kamar</h5>
                <div class="mb-4">
                    <label class="form-label">Pilih Kamar</label>
                    <select name="room_id" class="form-control rounded-3" required>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}">
                                {{ $room->room_number }} - {{ $room->room_type }}
                                | Rp {{ number_format($room->price_per_night, 0, ',', '.') }}/malam
                            </option>
                        @endforeach
                    </select>
                </div>

                <h5 class="fw-bold mb-3">Tanggal Menginap</h5>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Check-in</label>
                        <input type="date" name="check_in" class="form-control rounded-3" required>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">Check-out</label>
                        <input type="date" name="check_out" class="form-control rounded-3" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/reservations" class="btn btn-light px-4">Batal</a>
                    <button class="gold-btn">Simpan Reservasi</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="lux-card p-4">
            <h5 class="fw-bold mb-4">Ringkasan</h5>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Tipe Kamar</span>
                <strong>Dipilih dari form</strong>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Harga / Malam</span>
                <strong>Otomatis</strong>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Jumlah Malam</span>
                <strong>Otomatis</strong>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold">Total Harga</span>
                <h4 class="fw-bold text-gold mb-0">Dihitung Sistem</h4>
            </div>

            <p class="text-muted small mt-4">
                Total harga akan dihitung otomatis setelah reservasi disimpan berdasarkan tanggal check-in dan check-out.
            </p>
        </div>
    </div>
</div>
@endsection