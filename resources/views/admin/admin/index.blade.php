
@extends('layouts.app') 

@section('content')
<div class="container">
    <h2 class="font-bold text-xl mb-4">Daftar Pendaftar Ekstrakurikuler</h2>
    <table class="min-w-full bg-white">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Ekskul</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendaftar as $item)
            <tr>
                <td>{{ $item->user->name ?? '-' }}</td>
                <td>{{ $item->ekstrakurikuler->nama ?? '-' }}</td>
                <td>{{ $item->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
