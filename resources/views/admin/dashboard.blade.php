@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10">
    <h2 class="text-3xl font-extrabold mb-10 text-green-700 text-center tracking-wide">Dashboard Admin</h2>
    <!-- Tombol Cetak PDF dipindahkan ke halaman daftar pendaftar -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        <div class="bg-gradient-to-br from-green-500 to-blue-700 rounded-2xl shadow-lg p-8 text-center transform hover:scale-105 transition">
            <div class="text-4xl font-extrabold text-white drop-shadow mb-2">{{ $totalUser }}</div>
            <div class="text-white text-lg tracking-wide font-semibold drop-shadow">Total User</div>
        </div>
        <div class="bg-gradient-to-br from-pink-500 to-red-600 rounded-2xl shadow-lg p-8 text-center transform hover:scale-105 transition">
            <div class="text-4xl font-extrabold text-white drop-shadow mb-2">{{ $totalEkskul }}</div>
            <div class="text-white text-lg tracking-wide font-semibold drop-shadow">Total Ekskul</div>
        </div>
        <div class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl shadow-lg p-8 text-center transform hover:scale-105 transition">
            <div class="text-4xl font-extrabold text-white drop-shadow mb-2">{{ $totalPendaftar }}</div>
            <div class="text-white text-lg tracking-wide font-semibold drop-shadow">Total Pendaftar Ekskul</div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row justify-center gap-4 mt-6">
        <a href="{{ route('admin.pendaftar.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold shadow transition">Lihat Daftar Pendaftar</a>
        <a href="{{ route('admin.users.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold shadow transition">Lihat Daftar User</a>
    </div>
</div>

@endsection