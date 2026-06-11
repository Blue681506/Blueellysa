@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <div>
        <h1 class="fw-bold">Data Tamu</h1>
        <p class="text-muted">Daftar tamu Bluellysia Luxury Hotel</p>
    </div>

    <a href="/guests/create" class="btn text-white" style="background:#d4af37;">
        + Tambah Tamu
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th>No Identitas</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($guests as $guest)
                <tr>
                    <td class="fw-semibold">{{ $guest->name }}</td>
                    <td>{{ $guest->phone }}</td>
                    <td>{{ $guest->email }}</td>
                    <td>{{ $guest->identity_number }}</td>
                    <td>{{ $guest->address }}</td>
                    <td>
                        <a href="/guests/{{ $guest->id }}/edit" class="btn btn-sm btn-outline-dark">
                            Edit
                        </a>

                        <form action="/guests/{{ $guest->id }}" method="POST" class="d-inline">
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