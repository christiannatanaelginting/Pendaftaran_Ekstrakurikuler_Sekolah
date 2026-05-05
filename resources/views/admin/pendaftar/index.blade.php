@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h2 class="text-2xl font-bold mb-6 text-green-700 text-center">Daftar Seluruh Pendaftar Ekstrakurikuler</h2>
    <div class="flex flex-col md:flex-row justify-between mb-4 gap-2">
        <form method="GET" action="" class="flex flex-1 justify-start">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama/email/ekskul..." class="px-4 py-2 border rounded-l focus:outline-none">
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-r hover:bg-green-700">Cari</button>
        </form>
        <a href="{{ route('admin.laporan-pendaftar.pdf') }}" target="_blank" class="inline-flex items-center px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow transition duration-150 ease-in-out">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16v4m0 0H8m4 0h4m-4-4v4m0-4a4 4 0 100-8 4 4 0 000 8z" /></svg>
            Cetak PDF
        </a>
    </div>
    <table class="min-w-full bg-white rounded-lg shadow">
        <thead class="bg-green-600 text-white">
            <tr>
                <th class="px-4 py-2 border">No</th>
                <th class="px-4 py-2 border">Nama</th>
                <th class="px-4 py-2 border">Email</th>
                <th class="px-4 py-2 border">Kelas</th>
                <th class="px-4 py-2 border">Ekskul</th>
                <th class="px-4 py-2 border">Status</th>
                <th class="px-4 py-2 border">Tgl Daftar</th>
                <th class="px-4 py-2 border">Tgl Nonaktif</th>
                <th class="px-4 py-2 border">Semester</th>
                <th class="px-4 py-2 border">Tahun Ajaran</th>
                <th class="px-4 py-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $item)
            <tr class="text-center hover:bg-green-50">
                <td class="border px-4 py-2">{{ $i + 1 }}</td>
                <td class="border px-4 py-2">{{ $item->user->name ?? $item->name ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $item->user->email ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $item->user->kelas ?? $item->kelas ?? '-' }}</td>
                <td class="border px-4 py-2 capitalize">{{ $item->ekskul }}</td>
                @php
                    $isExpired = false;
                    if ($item->tahun_ajaran && $item->semester) {
                        $now = \Carbon\Carbon::now();
                        $tahun = explode('/', $item->tahun_ajaran);
                        if ($item->semester == 'Ganjil') {
                            // Anggap semester ganjil selesai di 1 Januari tahun kedua
                            $end = \Carbon\Carbon::createFromDate($tahun[1], 1, 1)->startOfDay();
                        } else {
                            // Anggap semester genap selesai di 1 Juli tahun kedua
                            $end = \Carbon\Carbon::createFromDate($tahun[1], 7, 1)->startOfDay();
                        }
                        $isExpired = $now->greaterThanOrEqualTo($end);
                    }
                @endphp
                <td class="border px-4 py-2">
                    @if($item->status == 'nonaktif' || $isExpired)
                        <span class="px-2 py-1 rounded text-white bg-gray-500">Nonaktif</span>
                    @else
                        <span class="px-2 py-1 rounded text-white bg-green-600">Aktif</span>
                    @endif
                </td>
                <td class="border px-4 py-2">{{ $item->tanggal_daftar ?? '-' }}</td>
                <td class="border px-4 py-2">
                    @if($item->status == 'nonaktif' && $item->tanggal_nonaktif)
                        {{ $item->tanggal_nonaktif }}
                    @elseif($isExpired)
                        {{ now() }}
                    @else
                        -
                    @endif
                </td>
                <td class="border px-4 py-2">{{ $item->semester ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $item->tahun_ajaran ?? '-' }}</td>
                <td class="border px-4 py-2">
                    <form action="{{ route('pendaftar.destroy', $item->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')" class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded">🚮</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="11" class="border px-4 py-4 text-center text-gray-500">Belum ada pendaftar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection