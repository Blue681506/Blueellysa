@extends('layouts.app')

@section('content')

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-5">

```
    <h2 class="fw-bold">Tambah Kamar Baru</h2>
    <p class="text-muted mb-4">
        Tambahkan kamar untuk Bluellysia Luxury Hotel
    </p>

    <form action="/rooms"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Nomor Kamar</label>
            <input type="text"
                   name="room_number"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Tipe Kamar</label>
            <input type="text"
                   name="room_type"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga per Malam</label>
            <input type="number"
                   name="price_per_night"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>

            <select name="status"
                    class="form-control">

                <option value="available">
                    Available
                </option>

                <option value="booked">
                    Booked
                </option>

                <option value="maintenance">
                    Maintenance
                </option>

            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">
                Foto Kamar
            </label>

            <input type="file"
                   name="image"
                   class="form-control">
        </div>

        <button class="btn text-white"
                style="background:#d4af37;">
            Simpan Kamar
        </button>

        <a href="/rooms"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>
```

</div>
@endsection
