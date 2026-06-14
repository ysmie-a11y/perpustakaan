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
        color:white;
        text-decoration:none;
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
    <h2>📦 Form Pengembalian Buku</h2>

    <form action="{{ route('pengembalian.store') }}" method="POST">
        @csrf

        {{-- PILIH PEMINJAMAN --}}
        <div class="form-group">
            <label>Peminjaman Aktif</label>

            <select name="peminjaman_id" class="form-control" required>
                @foreach($peminjaman as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->user->name }} - {{ $p->buku->judul }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- TANGGAL KEMBALI --}}
        <div class="form-group">
            <label>Tanggal Kembali</label>

            <input type="date"
                   name="tanggal_kembali"
                   class="form-control"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Kembalikan
        </button>

        <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

@endsection