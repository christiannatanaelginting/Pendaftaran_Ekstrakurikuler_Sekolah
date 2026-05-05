@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<style>
    .admin-stat-card {
        color: #fff;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.13) !important;
        margin-bottom: 2rem;
        padding: 2.5rem 1.5rem;
        font-weight: bold;
        font-size: 1.2rem;
        border: none !important;
    }
    .row > .col-md-4:nth-child(1) > .admin-stat-card {
        background: linear-gradient(135deg, #0938d1ff 0%, #38ef7d 100%) !important;
    }
    .row > .col-md-4:nth-child(2) > .admin-stat-card {
        background: linear-gradient(135deg, #ff5f6d 0%, #ffc371 100%) !important;
    }
    .row > .col-md-4:nth-child(3) > .admin-stat-card {
        background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%) !important;
    }
</style>
<div class="container mt-5">
    <h2 class="mb-4">Selamat datang, Admin!</h2>
    <div class="row">
        <!-- Card 1 -->
        <div class="col-md-4">
            <div class="admin-stat-card text-center">
                <h5 class="card-title">Jumlah Pengguna</h5>
                <p class="card-text fs-4">{{ $userCount ?? 0 }}</p>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="col-md-4">
            <div class="admin-stat-card text-center">
                <h5 class="card-title">Total Pendaftar</h5>
                <p class="card-text fs-4">{{ $registrantCount ?? 0 }}</p>
            </div>
        </div>
        <!-- Card 3 -->
        <div class="col-md-4">
            <div class="admin-stat-card text-center">
                <h5 class="card-title">Data Hari Ini</h5>
                <p class="card-text fs-4">{{ $todayStats ?? 0 }}</p>
            </div>
        </div>
    </div>
    <h2 class="mb-4">Daftar Seluruh Pendaftar Ekstrakurikuler</h2>
    <a href="{{ route('admin.laporan-pendaftar.pdf') }}" target="_blank" class="btn btn-success mb-3">Cetak PDF</a>
    <table>
        <!-- ...tabel daftar pendaftar... -->
    </table>
</div>
@endsection
