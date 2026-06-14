@extends('layouts.user')

@section('content')

<style>
    body {
        background: #f4f6f9;
    }

    .dashboard-title {
        font-weight: bold;
        margin-bottom: 20px;
    }

    .welcome-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }

    .card-dashboard {
        border: none;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        transition: 0.3s;
        height: 100%;
    }

    .card-dashboard:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .card-body {
        text-align: center;
        padding: 30px 20px;
    }

    .icon {
        font-size: 45px;
        margin-bottom: 10px;
    }

    .btn-dashboard {
        margin-top: 10px;
        border-radius: 8px;
        font-weight: bold;
    }
</style>

<h2 class="dashboard-title">👤 Dashboard User</h2>

<!-- Welcome Card -->
<div class="card welcome-card">
    <div class="card-body text-start">
        <h4>Selamat Datang, {{ session('name') }} 👋</h4>
        <p class="text-muted mb-0">
            Silakan melihat koleksi buku dan melakukan peminjaman.
        </p>
    </div>
</div>

<div class="mb-3">
<a href="{{ url('/dashboard/anggota') }}" class="btn btn-primary">
    👤 Lengkapi / Lihat Profil
</a>
</div>


<div class="row g-4">

    <!-- Buku -->
    <div class="col-md-6">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="icon">📚</div>
                <h5>Daftar Buku</h5>
                <p>Lihat seluruh koleksi buku yang tersedia.</p>
                <a href="/dashboard/buku" class="btn btn-primary btn-dashboard">
                    Lihat Buku
                </a>
            </div>
        </div>
    </div>

    <!-- Peminjaman -->
    <div class="col-md-6">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="icon">📥</div>
                <h5>Peminjaman Buku</h5>
                <p>Ajukan dan kelola peminjaman buku.</p>
                <a href="/dashboard/pinjam" class="btn btn-success btn-dashboard">
                    Pinjam Buku
                </a>
            </div>
        </div>
    </div>

</div>

@endsection