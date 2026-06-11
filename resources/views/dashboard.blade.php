@extends('layouts.app')

@section('content')

<div class="hero-banner mb-4">
    <div>
        <p class="welcome-text">Welcome to</p>
        <h1>BLUELLYSIA<br>LUXURY HOTEL</h1>
        <p class="tagline">Experience Luxury Beyond Expectations</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md">
        <div class="stat-card">
            <div class="stat-icon navy"><i class="bi bi-building"></i></div>
            <div>
                <small>TOTAL KAMAR</small>
                <h3>{{ $totalRooms }}</h3>
                <span>Kamar</span>
            </div>
        </div>
    </div>

    <div class="col-md">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-door-open"></i></div>
            <div>
                <small>KAMAR TERSEDIA</small>
                <h3>{{ $availableRooms }}</h3>
                <span>Kamar</span>
            </div>
        </div>
    </div>

    <div class="col-md">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-calendar-check"></i></div>
            <div>
                <small>RESERVASI AKTIF</small>
                <h3>{{ $activeReservations }}</h3>
                <span>Reservasi</span>
            </div>
        </div>
    </div>

    <div class="col-md">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-person"></i></div>
            <div>
                <small>TOTAL TAMU</small>
                <h3>{{ $totalGuests }}</h3>
                <span>Tamu</span>
            </div>
        </div>
    </div>

    <div class="col-md">
        <div class="stat-card">
            <div class="stat-icon gold"><i class="bi bi-cash-stack"></i></div>
            <div>
                <small>PENDAPATAN</small>
                <h4>Rp {{ number_format($totalPayments, 0, ',', '.') }}</h4>
                <span>Total</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="lux-card p-4">
            <h5 class="fw-bold mb-3">Reservasi Terbaru</h5>

            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Tamu</th>
                        <th>Kamar</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestReservations as $reservation)
                        <tr>
                            <td>{{ $reservation->guest->name }}</td>
                            <td>{{ $reservation->room->room_type }}</td>
                            <td>{{ $reservation->check_in }}</td>
                            <td>{{ $reservation->check_out }}</td>
                            <td><span class="badge bg-success">{{ ucfirst($reservation->status) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-5">
        <div class="lux-card p-4">
            <h5 class="fw-bold">Pendapatan Hotel</h5>
            <h2 class="fw-bold mt-3">Rp {{ number_format($totalPayments, 0, ',', '.') }}</h2>
            <p class="text-muted">Total Revenue</p>

            <div class="chart-box mt-4">
                <div style="height:80%;"></div>
                <div style="height:60%;"></div>
                <div style="height:70%;"></div>
                <div style="height:50%;"></div>
                <div style="height:75%;"></div>
                <div style="height:95%;"></div>
            </div>
        </div>
    </div>
</div>

<style>
.hero-banner{
    min-height:320px;
    border-radius:24px;
    padding:60px;
    display:flex;
    align-items:center;
    color:white;
    background:
    linear-gradient(90deg, rgba(0,0,0,.75), rgba(0,0,0,.25)),
    url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1500&q=80');
    background-size:cover;
    background-position:center;
}

.welcome-text{
    color:#d4af37;
    font-size:28px;
    font-style:italic;
}

.hero-banner h1{
    font-size:56px;
    font-weight:800;
    line-height:1.05;
    font-family:Georgia,serif;
}

.tagline{
    color:#f5d879;
}

.stat-card{
    background:white;
    border-radius:18px;
    padding:20px;
    display:flex;
    gap:15px;
    align-items:center;
    box-shadow:0 8px 25px rgba(15,23,42,.08);
    min-height:115px;
}

.stat-icon{
    width:55px;
    height:55px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:24px;
}

.navy{background:#061f3f;}
.green{background:#16a34a;}
.blue{background:#1d4ed8;}
.purple{background:#4338ca;}
.gold{background:#b88a1d;}

.chart-box{
    height:220px;
    display:flex;
    align-items:end;
    gap:15px;
}

.chart-box div{
    flex:1;
    background:linear-gradient(#d4af37,#b88a1d);
    border-radius:12px 12px 0 0;
}
</style>

@endsection