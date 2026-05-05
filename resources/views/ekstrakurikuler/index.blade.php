@extends('layouts.app')

@section('title', 'Daftar Ekstrakurikuler')

@section('content')
<div class="container my-5">
    <div class="text-center mb-5">
        <h1>🎯 Ekstrakurikuler Pesantren</h1>
        <p>Kembangkan Bakat dan Minat dalam Lingkungan Islami</p>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @forelse($ekskulList as $ekskul)
        <div class="col">
            <div class="card h-100 shadow-sm ekskul-card">
                <div class="card-body">
                    <h5 class="card-title">{{ $ekskul->nama }}</h5>
                    <p class="card-text">{{ $ekskul->deskripsi }}</p>
<ul class="list-unstyled">
    <li><strong>Hari:</strong> {{ $ekskul->jadwal }}</li>
    <li><strong>Jumlah Peserta:</strong> {{ $ekskul->jumlah_peserta ?? '0' }}</li>
    <li><strong>Tingkat:</strong> {{ ucfirst($ekskul->tingkat) }}</li>
</ul>
@auth
                    <form action="{{ route('registrations.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="ekstrakurikuler_id" value="{{ $ekskul->id }}">
                        <button type="submit" class="btn btn-warning w-100">Bergabung Sekarang</button>
                    </form>
@endauth
@guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">Login untuk Bergabung</a>
@endguest
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">Belum ada ekstrakurikuler yang tersedia saat ini.</div>
        </div>
        @endforelse
    </div>
</div>
@endsection
<form action="{{ route('registrations.store') }}" method="POST">
    @csrf
    <input type="hidden" name="ekstrakurikuler_id" value="{{ $ekskul->id }}">
    <button type="submit" class="btn btn-primary w-100">Daftar Sekarang</button>
</form>
