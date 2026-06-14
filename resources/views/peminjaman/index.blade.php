@extends('layouts.app')

@section('content')

<div class="container">
    <h2 class="mb-3">Data Peminjaman</h2>

    <a href="{{ route('peminjaman.create') }}"
       class="btn btn-primary mb-3">
       Tambah Peminjaman
    </a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($peminjaman as $key => $p)
            <tr>
                <td>{{ $key + 1 }}</td>

                <td>{{ $p->anggota->nama ?? '-' }}</td>
                <td>{{ $p->buku->judul ?? '-' }}</td>
                <td>{{ $p->tanggal_peminjaman}}</td>

                <td>
                    <a href="{{ route('peminjaman.edit', $p->id) }}"
                       class="btn btn-warning btn-sm">
                       Edit
                    </a>

                    <form action="{{ route('peminjaman.destroy', $p->id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">
                    Tidak ada data peminjaman
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="text-center mt-3">
        <a href="/kembali" class="btn btn-secondary text-center">
            ⬅ Kembali
        </a>
    </div>
</div>

@endsection