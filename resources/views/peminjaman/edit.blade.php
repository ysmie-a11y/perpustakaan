@extends('layouts.app')

@section('content')

<style>
    body{
        background:#f4f6f9;
    }

    .card-form{
        max-width:550px;
        margin:40px auto;
        background:white;
        padding:30px;
        border-radius:15px;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
    }

    .card-form h2{
        text-align:center;
        margin-bottom:20px;
        color:#333;
    }

    .form-group{
        margin-bottom:15px;
    }

    .form-group label{
        display:block;
        margin-bottom:5px;
        font-weight:bold;
    }

    .form-control{
        width:100%;
        padding:10px;
        border:1px solid #ddd;
        border-radius:8px;
    }

    .btn{
        padding:10px 20px;
        border:none;
        border-radius:8px;
        cursor:pointer;
        text-decoration:none;
        color:white;
    }

    .btn-primary{
        background:#0d6efd;
    }

    .btn-primary:hover{
        background:#0b5ed7;
    }

    .btn-secondary{
        background:#6c757d;
    }
</style>

<div class="card-form">
    <h2>✏️ Edit Peminjaman</h2>

    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- ANGGOTA --}}
        <div class="form-group">
            <label>Nama Anggota</label>
            <select name="anggota_id" class="form-control" required>
                @foreach($anggota as $a)
                    <option value="{{ $a->id }}"
                        {{ $peminjaman->anggota_id == $a->id ? 'selected' : '' }}>
                        {{ $a->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- BUKU --}}
        <div class="form-group">
            <label>Judul Buku</label>
            <select name="buku_id" class="form-control" required>
                @foreach($buku as $b)
                    <option value="{{ $b->id }}"
                        {{ $peminjaman->buku_id == $b->id ? 'selected' : '' }}>
                        {{ $b->judul }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- TANGGAL --}}
        <div class="form-group">
            <label>Tanggal Peminjaman</label>
            <input type="date"
                   name="tanggal_peminjaman"
                   class="form-control"
                   value="{{ $peminjaman->tanggal_peminjaman }}"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

@endsection