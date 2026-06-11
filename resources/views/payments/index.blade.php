@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Pembayaran</h1>
        <p class="text-muted">Kelola pembayaran dan invoice hotel</p>
    </div>

    <a href="/payments/create" class="gold-btn">
        <i class="bi bi-plus"></i> Tambah Pembayaran
    </a>
</div>

<div class="lux-card p-4">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Tamu</th>
                <th>Kamar</th>
                <th>Total</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
                
            </tr>
        </thead>

        <tbody>
            @forelse($payments as $payment)
            <tr>
                <td class="fw-bold">
                    INV-{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}
                    
                </td>

                <td>{{ $payment->reservation->guest->name }}</td>
                <td>{{ $payment->reservation->room->room_type }}</td>

                <td class="fw-bold text-gold">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    
                </td>

                <td>{{ strtoupper($payment->method) }}</td>

                <td>
                    <span class="badge bg-success-subtle text-success px-3 py-2">
                        PAID
                    </span>

                </td>

                <td>{{ $payment->payment_date }}</td>

                <td>
                    <a href="/payments/{{ $payment->id }}" class="btn btn-sm btn-outline-dark">
                        Invoice
                    </a>
                    
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted py-4">
                    Belum ada pembayaran.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection