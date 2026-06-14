@extends('layouts.user')

@section('content')

<h2>👤 Data Anggota</h2>

@if($anggota)
    <div class="card mt-3">
        <div class="card-body">
            <p><b>Nama:</b> {{ $anggota->nama }}</p>
            <p><b>Kelas:</b> {{ $anggota->kelas }}</p>
            <p><b>Alamat:</b> {{ $anggota->alamat }}</p>
            <p><b>No HP:</b> {{ $anggota->no_hp }}</p>

            <a href="/dashboard/anggota/edit" class="btn btn-warning">
                Edit Profil
            </a>
        </div>
    </div>

@else

    <div class="card mt-3">
        <div class="card-body">

            <form method="POST" action="{{ url('/dashboard/anggota') }}">
                @csrf

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Kelas</label>
                    <input type="text" name="kelas" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <input type="text" name="alamat" class="form-control">
                </div>

                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text" name="no_hp" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Profil
                </button>

            </form>

        </div>
    </div>

@endif

@endsection