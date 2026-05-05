@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white shadow-lg rounded-lg p-8">
    <h2 class="text-2xl font-bold mb-6 text-green-700 text-center">Profil Saya</h2>
    <div class="flex flex-col items-center">
        <div class="w-24 h-24 rounded-full bg-green-200 flex items-center justify-center mb-4">
            <svg class="w-16 h-16 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="4"/><path d="M5.5 21a7.5 7.5 0 0 1 13 0"/></svg>
        </div>
        <div class="text-lg font-semibold mb-2">{{ Auth::user()->name }}</div>
        <div class="text-gray-600 mb-2">{{ Auth::user()->email }}</div>
        <div class="text-gray-600 mb-2">Kelas: {{ Auth::user()->kelas ?? '-' }}</div>
        <div class="mt-6">
            <a href="/daftar-saya" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Lihat Daftar Ekskul Saya</a>
        </div>
    </div>
</div>
@endsection
