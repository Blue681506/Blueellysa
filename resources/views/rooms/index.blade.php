@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Kamar</h1>
        <p class="text-muted">Kelola kamar Bluellysia Luxury Hotel</p>
    </div>

    <a href="/rooms/create" class="gold-btn">
        <i class="bi bi-plus"></i> Tambah Kamar
    </a>
</div>

<div class="d-flex gap-3 mb-4">
    <div class="flex-grow-1">
        <input type="text" class="form-control rounded-4 py-3" placeholder="🔍 Cari kamar...">
    </div>

    <button class="btn btn-light rounded-4 px-4">
        <i class="bi bi-filter"></i> Filter
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-4">
        {{ session('success') }}
    </div>
@endif

<div class="row g-4">
    @forelse($rooms as $room)
        <div class="col-md-4">
            <div class="room-card">

                @if($room->image)
                    <img src="{{ asset('storage/' . $room->image) }}"
                         class="room-img"
                         alt="{{ $room->room_type }}">
                @else
                    <img src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=900&q=80"
                         class="room-img"
                         alt="Default Room Image">
                @endif

                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="fw-bold mb-1">
                                {{ $room->room_type }}
                            </h5>

                            <p class="text-muted small mb-2">
                                Room {{ $room->room_number }}
                            </p>
                        </div>

                        @if($room->status == 'available')
                            <span class="badge bg-success-subtle text-success">
                                Tersedia
                            </span>
                        @elseif($room->status == 'booked')
                            <span class="badge bg-warning-subtle text-warning">
                                Dipesan
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger">
                                Perawatan
                            </span>
                        @endif
                    </div>

                    <h6 class="fw-bold mt-3">
                        Rp {{ number_format($room->price_per_night, 0, ',', '.') }}
                        <span class="text-muted fw-normal">/ malam</span>
                    </h6>

                    <div class="d-flex justify-content-between text-muted small mt-3">
                        <span><i class="bi bi-person"></i> 2 Tamu</span>
                        <span><i class="bi bi-door-closed"></i> 1 King Bed</span>
                        <span><i class="bi bi-arrows-angle-expand"></i> 35 m²</span>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="/rooms/{{ $room->id }}/edit"
                           class="btn btn-sm btn-outline-dark flex-fill">
                            Edit
                        </a>

                        <form action="/rooms/{{ $room->id }}"
                              method="POST"
                              class="flex-fill">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-outline-danger w-100"
                                    onclick="return confirm('Yakin ingin menghapus kamar ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="lux-card p-5 text-center">
                <h4 class="fw-bold">Belum ada data kamar</h4>
                <p class="text-muted">Silakan tambahkan kamar baru terlebih dahulu.</p>

                <a href="/rooms/create" class="gold-btn">
                    + Tambah Kamar
                </a>
            </div>
        </div>
    @endforelse
</div>

<style>
    .room-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(15,23,42,.08);
        transition: .25s;
        height: 100%;
    }

    .room-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 35px rgba(15,23,42,.15);
    }

    .room-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        display: block;
    }
</style>
@endsection