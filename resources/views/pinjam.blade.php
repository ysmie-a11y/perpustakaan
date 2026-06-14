@extends('layouts.user')

@section('content')

<h2 class="mb-4">📥 Pinjam Buku</h2>

<div class="card">
    <div class="card-body">

        <form action="{{ route('pinjam.store') }}" method="POST">
            @csrf

            {{-- PILIH BUKU --}}
            <div class="mb-3">
                <label class="form-label">Pilih Buku</label>
                <select name="buku_id" class="form-control" required>
                    <option value="">-- Pilih Buku --</option>

                    @foreach($buku as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->judul }} (Stok: {{ $item->stok }})
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- TANGGAL PINJAM --}}
            <div class="mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tanggal_peminjaman" class="form-control" required>
            </div>

            {{-- BUTTON --}}
            <button type="submit" class="btn btn-success">
                📥 Pinjam Buku
            </button>

            <a href="{{ url('/dashboard') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection