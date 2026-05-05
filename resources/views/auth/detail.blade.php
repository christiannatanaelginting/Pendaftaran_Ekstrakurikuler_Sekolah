{{-- resources/views/detail.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black p-6 text-white">
    <h1 class="text-3xl font-bold mb-8 text-center">Daftar Ekstrakurikuler</h1>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($ekskuls as $ekskul)
        <div class="bg-gray-800 rounded-xl shadow-lg hover:scale-105 transform transition duration-300 overflow-hidden">
            <div class="p-4 text-center">
                <img src="{{ asset('storage/' . $ekskul->gambar) }}" alt="{{ $ekskul->nama }}" class="w-24 h-24 mx-auto rounded-full mb-3 bg-white object-cover shadow">
                <div class="text-sm text-gray-400">#{{ str_pad($ekskul->id, 3, '0', STR_PAD_LEFT) }}</div>
                <h2 class="text-xl font-semibold">{{ $ekskul->nama }}</h2>
                <div class="mt-2 flex justify-center flex-wrap gap-2">
                    @foreach(!empty($ekskul->kategori) ? explode(',', $ekskul->kategori) : [] as $kategori)
                        <span class="text-xs bg-blue-600 px-3 py-1 rounded-full">
                            {{ ucfirst($kategori) }}
                        </span>
                    @endforeach
                </div>
                <a href="{{ route('ekskul.detail', $ekskul->slug) }}" class="block mt-4 text-sm text-yellow-400 hover:underline">Lihat Detail</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
