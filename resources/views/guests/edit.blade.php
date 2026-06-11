@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-5">
        <h2 class="fw-bold">Edit Tamu</h2>
        <p class="text-muted mb-4">Perbarui data tamu hotel</p>

        <form action="/guests/{{ $guest->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Tamu</label>
                <input type="text" name="name" class="form-control" value="{{ $guest->name }}">
            </div>

            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="phone" class="form-control" value="{{ $guest->phone }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $guest->email }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control">{{ $guest->address }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">No Identitas</label>
                <input type="text" name="identity_number" class="form-control" value="{{ $guest->identity_number }}">
            </div>

            <button class="btn text-white" style="background:#d4af37;">
                Update Tamu
            </button>

            <a href="/guests" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection