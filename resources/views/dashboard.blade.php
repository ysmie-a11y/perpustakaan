@extends('layouts.app')

@section('content')

<style>
    body {
        background: #f4f6f9;
    }

    .dashboard-title {
        font-weight: bold;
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
        font-size: 40px;
        margin-bottom: 10px;
    }

    .btn-dashboard {
        margin-top: 10px;
        border-radius: 8px;
        font-weight: bold;
    }
</style>

<h2 class="dashboard-title">📊 Dashboard Perpustakaan</h2>

<div class="row g-3">

    <!-- Buku -->
    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="icon">📚</div>
                <h5>Buku</h5>
                <a href="/buku" class="btn btn-primary btn-dashboard">Kelola</a>
            </div>
        </div>
    </div>

    <!-- Anggota -->
    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="icon">👥</div>
                <h5>Anggota</h5>
                <a href="/anggota" class="btn btn-primary btn-dashboard">Kelola</a>
            </div>
        </div>
    </div>

    

    <!-- Pengembalian -->
    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="icon">📤</div>
                <h5>Pengembalian</h5>
                <a href="/pengembalian" class="btn btn-primary btn-dashboard">Kelola</a>
            </div>
        </div>
    </div>

</div>



@endsection