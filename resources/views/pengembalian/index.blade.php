@extends('layouts.app')

@section('content')

<style>
    body{
        background: #f4f6f9;
    }

    .container-custom{
        width: 90%;
        margin: 40px auto;
    }

    .card-table{
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    h2{
        margin-bottom: 20px;
        color: #333;
    }

    .btn{
        padding: 8px 15px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        color: white;
        cursor: pointer;
    }

    .btn-primary{
        background: #0d6efd;
    }

    .btn-danger{
        background: #dc3545;
    }

    table{
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    th{
        background: #0d6efd;
        color: white;
        padding: 12px;
    }

    td{
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    tr:hover{
        background: #f8f9fa;
    }
</style>

<div class="container-custom">
    <div class="card-table">

        <h2>📚 Data Pengembalian</h2>

        <a href="{{ route('pengembalian.create') }}"
           class="btn btn-primary">
           + Tambah Pengembalian
        </a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($pengembalian as $key => $p)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $p->peminjaman->user->name }}</td>
                    <td>{{ $p->peminjaman->buku->judul }}</td>
                    <td>{{ $p->peminjaman->tanggal_peminjaman }}</td>
                    <td>{{ $p->tanggal_kembali }}</td>

                    <td>
                        <form action="{{ route('pengembalian.destroy', $p->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="text-center mt-3">
        <a href="/kembali" class="btn btn-secondary text-center">
            ⬅ Kembali
        </a>
    </div>

    </div>
</div>

@endsection