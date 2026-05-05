@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h2 class="text-2xl font-bold mb-6 text-green-700">Daftar Seluruh User</h2>
    <table class="min-w-full bg-white rounded-lg shadow">
        <thead class="bg-green-600 text-white">
            <tr>
                <th class="px-4 py-2 border">No</th>
                <th class="px-4 py-2 border">Nama</th>
                <th class="px-4 py-2 border">Email</th>
                <th class="px-4 py-2 border">Kelas</th>
                <th class="px-4 py-2 border">Role</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $i => $user)
            <tr class="text-center hover:bg-green-50">
                <td class="border px-4 py-2">{{ $i + 1 }}</td>
                <td class="border px-4 py-2">{{ $user->name }}</td>
                <td class="border px-4 py-2">{{ $user->email }}</td>
                <td class="border px-4 py-2">{{ $user->kelas ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $user->role_id == 1 ? 'Admin' : 'User' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
