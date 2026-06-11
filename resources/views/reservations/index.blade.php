@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <div>
        <h1 class="fw-bold">Data Reservasi</h1>
        <p class="text-muted">Reservasi kamar Bluellysia Luxury Hotel</p>
    </div>

    <a href="/reservations/create" class="btn text-white" style="background:#d4af37;">
        + Buat Reservasi
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->guest->name }}</td>
                    <td>{{ $reservation->room->room_number }} - {{ $reservation->room->room_type }}</td>
                    <td>{{ $reservation->check_in }}</td>
                    <td>{{ $reservation->check_out }}</td>
                    <td>Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-success">
                            {{ ucfirst($reservation->status) }}
                        </span>
                    </td>
                    <td>
                        <form action="/reservations/{{ $reservation->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection