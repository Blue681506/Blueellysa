@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-5">

        <h2 class="fw-bold">Edit Kamar</h2>
        <p class="text-muted mb-4">Perbarui data kamar hotel</p>

        <form action="/rooms/{{ $room->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nomor Kamar</label>
                <input type="text"
                       name="room_number"
                       class="form-control"
                       value="{{ $room->room_number }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Tipe Kamar</label>
                <input type="text"
                       name="room_type"
                       class="form-control"
                       value="{{ $room->room_type }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Harga per Malam</label>
                <input type="number"
                       name="price_per_night"
                       class="form-control"
                       value="{{ $room->price_per_night }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>

                <select name="status" class="form-control">

                    <option value="available"
                        {{ $room->status == 'available' ? 'selected' : '' }}>
                        Available
                    </option>

                    <option value="booked"
                        {{ $room->status == 'booked' ? 'selected' : '' }}>
                        Booked
                    </option>

                    <option value="maintenance"
                        {{ $room->status == 'maintenance' ? 'selected' : '' }}>
                        Maintenance
                    </option>

                </select>
            </div>

            <button class="btn text-white" style="background:#d4af37;">
                Update Kamar
            </button>

            <a href="/rooms" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>
@endsection