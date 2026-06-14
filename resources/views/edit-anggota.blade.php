@extends('layouts.user')

@section('content')

<h2>Edit Anggota</h2>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="/dashboard/anggota/update">
    @csrf

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control"
               value="{{ $anggota->nama }}" required>
    </div>

    <div class="mb-3">
        <label>Kelas</label>
        <input type="text" name="kelas" class="form-control"
               value="{{ $anggota->kelas }}">
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control"
               value="{{ $anggota->alamat }}">
    </div>

    <div class="mb-3">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control"
               value="{{ $anggota->no_hp }}">
    </div>

    <button class="btn btn-primary">
        Update
    </button>
</form>

@endsection