<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    /**
     * Tampilkan daftar pendaftaran pengguna yang sedang login
     */
    public function index()
    {
        $registrations = Registration::with('ekstrakurikuler')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('registrations.index', compact('registrations'));
    }

    /**
     * Simpan data pendaftaran baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
            'level' => 'nullable|string|max:50'
        ]);

        // Cegah pendaftaran ganda
        $existing = Registration::where('user_id', Auth::id())
            ->where('ekstrakurikuler_id', $request->ekstrakurikuler_id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Kamu sudah mendaftar ekskul ini.');
        }

        Registration::create([
            'user_id' => Auth::id(),
            'ekstrakurikuler_id' => $request->ekstrakurikuler_id,
            'level' => $request->level,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Pendaftaran berhasil dikirim.');
    }

    /**
     * Untuk admin: Tampilkan semua pendaftaran
     */
    public function adminIndex()
    {
        $registrations = Registration::with(['ekstrakurikuler', 'user'])->latest()->get();

        return view('admin.registrations.index', compact('registrations'));
    }

    /**
     * Untuk admin: Update status pendaftaran
     */
    public function updateStatus(Request $request, Registration $registration)
    {
        $request->validate([
            'status' => 'required|in:pending,diterima,ditolak'
        ]);

        $registration->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status pendaftaran diperbarui.');
    }
}
