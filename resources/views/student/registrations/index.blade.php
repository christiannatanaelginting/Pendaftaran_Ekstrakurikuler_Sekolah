@extends('layouts.app')

@section('title', 'Pendaftaran Saya')

@section('content')
<div class="container my-4">
    <h3 class="mb-3">📋 Daftar Pendaftaran Ekstrakurikuler</h3>

    @if($registrations->isEmpty())
        <div class="alert alert-info">
            Kamu belum mendaftar ekstrakurikuler apapun.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Nama Ekstrakurikuler</th>
                        <th>Status</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($registrations as $index => $reg)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $reg->ekstrakurikuler->name }}</td>
                            <td>
                                @if($reg->status === 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif($reg->status === 'rejected')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @endif
                            </td>
                            <td>{{ $reg->created_at->translatedFormat('d F Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
