@extends('layouts.app')

@section('content')
<style>
    .card-custom {
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        padding: 20px;
        background: white;
    }

    .btn-primary {
        border-radius: 8px;
        font-weight: bold;
    }

    table {
        border-radius: 10px;
        overflow: hidden;
    }

    th {
        background-color: #667eea;
        color: white;
        text-align: center;
    }

    td {
        text-align: center;
    }

    tr:hover {
        background-color: #f1f5ff;
        transition: 0.3s;
    }

    .btn-edit {
        padding: 6px 10px;
        background: #4CAF50;
        color: white;
        border-radius: 5px;
        text-decoration: none;
    }

    .btn-edit:hover {
        background: #45a049;
    }

    .btn-hapus {
        padding: 6px 10px;
        background: #e74c3c;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn-hapus:hover {
        background: #c0392b;
    }

    form {
        display: inline;
    }
</style>
<div class="container mt-4"><div class="card-custom">

    
    <h2 class="mb-3 text-center">Data Buku</h2>
    <a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">
    + Tambah Buku
</a>

<table class="table table-bordered">
   
    <tr>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Penerbit</th>
        <th>Tahun</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    @foreach($buku as $b)
    <tr>
        <td>{{ $b->judul }}</td>
        <td>{{ $b->penulis }}</td>
        <td>{{ $b->penerbit }}</td>
        <td>{{ $b->tahun_terbit }}</td>
        <td>{{ $b->stok }}</td>
        <td>
            <a href="{{ route('buku.edit',$b->id) }}" class="btn-edit">Edit</a>

            <form action="{{ route('buku.destroy',$b->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-hapus">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
        <div class="text-center mt-3">
        <a href="/kembali" class="btn btn-secondary text-center">
            ⬅ Kembali
        </a>
    </div>

</div>
</div></div>
@stop