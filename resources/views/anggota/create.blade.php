@extends('layouts.app')

@section('content')

<style>
    body{
        background: #f4f6f9;
    }

    .card-form{
        max-width: 550px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .card-form h2{
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }

    .form-group{
        margin-bottom: 15px;
    }

    .form-group label{
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
    }

    .form-control{
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
    }

    textarea.form-control{
        resize: none;
    }

    .btn{
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
    }

    .btn-primary{
        background: #0d6efd;
        color: white;
    }

    .btn-primary:hover{
        background: #0b5ed7;
    }

    .btn-secondary{
        background: #6c757d;
        color: white;
        margin-left: 5px;
    }

    .btn-secondary:hover{
        background: #5c636a;
    }
</style>

<div class="card-form">
    <h2>📚 Tambah Anggota</h2>

    <form action="{{ route('anggota.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Anggota</label>
            <input type="text"
                   name="nama"
                   class="form-control"
                   placeholder="Masukkan nama anggota"
                   required>
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <input type="text"
                   name="kelas"
                   class="form-control"
                   placeholder="Masukkan kelas"
                   required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat"
                      class="form-control"
                      rows="4"
                      placeholder="Masukkan alamat anggota"
                      required></textarea>
        </div>

        <div class="form-group">
            <label>Telepon</label>
            <input type="text"
                   name="no_hp"
                   class="form-control"
                   placeholder="Masukkan no telepon"
                   required>
        </div>
        

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="{{ route('anggota.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

@endsection
<a href="{{ route('anggota.index') }}"
   class="btn btn-secondary">
    Kembali
</a>