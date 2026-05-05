@extends('layouts.app')

@section('content')
@if(session('success'))
    <div id="popup-success" class="fixed inset-0 flex items-center justify-center z-50">
        <div class="bg-white border border-green-400 shadow-lg rounded-lg px-8 py-6 flex flex-col items-center animate-fade-in">
            <svg class="w-12 h-12 text-green-500 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9 12l2 2l4-4"/></svg>
            <div class="text-lg font-semibold text-green-700 mb-2">{{ session('success') }}</div>
        </div>
        <div class="fixed inset-0 bg-black opacity-30"></div>
    </div>
    <script>
        setTimeout(function() {
            document.getElementById('popup-success').style.display = 'none';
        }, 2000);
    </script>
@endif

<div class="max-w-5xl mx-auto mt-10 bg-white shadow-lg rounded-lg p-6">
    <h2 class="text-2xl font-bold mb-6 text-green-700 text-center">Daftar Pendaftar Ekstrakurikuler</h2>

    <table class="w-full border border-collapse border-gray-300">
        <thead class="bg-green-600 text-white">
            <tr>
                <th class="border px-4 py-2">No</th>
                <th class="border px-4 py-2">Nama</th>
                <th class="border px-4 py-2">Kelas</th>
                <th class="border px-4 py-2">Ekskul</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $i => $item)
                <tr class="text-center hover:bg-green-50">
                    <td class="border px-4 py-2">{{ $i + 1 }}</td>
                    <td class="border px-4 py-2">{{ $item->nama }}</td>
                    <td class="border px-4 py-2">{{ $item->kelas }}</td>
                    <td class="border px-4 py-2 capitalize">{{ $item->ekskul }}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('pendaftar.edit', $item->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm px-3 py-1 rounded">Edit</a>

                        <form action="{{ route('pendaftar.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus data ini?')"
                                class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="border px-4 py-4 text-center text-gray-500">
                        Belum ada pendaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

