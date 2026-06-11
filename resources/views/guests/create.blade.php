@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-5">
        <h2 class="fw-bold">Tambah Tamu</h2>
        <p class="text-muted mb-4">Tambahkan data tamu hotel</p>

        <form action="/guests" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Tamu</label>
                <input type="text" name="name" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">No Identitas</label>
                <input type="text" name="identity_number" class="form-control">
            </div>

            <button class="btn text-white" style="background:#d4af37;">
                Simpan Tamu
            </button>

            <a href="/guests" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection