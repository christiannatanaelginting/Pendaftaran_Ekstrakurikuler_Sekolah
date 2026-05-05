<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ekstrakurikuler;
use App\Models\Registration;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUser = User::count();
        $totalEkskul = Ekstrakurikuler::count();
        $totalPendaftar = \App\Models\EkskulPendaftar::count();

        // Ambil riwayat pendaftar ekskul, urut terbaru
        $riwayatPendaftar = \App\Models\EkskulPendaftar::with('user')->orderBy('tanggal_daftar', 'desc')->get();

        return view('admin.dashboard', compact('totalUser', 'totalEkskul', 'totalPendaftar', 'riwayatPendaftar'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (auth('web')->attempt($credentials)) {
        
            if (auth('web')->check() && auth('web')->user()->role_id == 1) { // misal 1 = admin
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            } else {
                auth('web')->logout();
                return back()->withErrors(['email' => 'Anda bukan admin.']);
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function users()
    {
        $users = \App\Models\User::all();
        return view('admin.users.index', compact('users'));
    }

    public function exportPendaftarPdf()
    {
        $pendaftar = \App\Models\EkskulPendaftar::with('user')->get();
        $tanggal = now()->format('d-m-Y H:i');
        return Pdf::loadView('admin.admin.laporan_pdf', compact('pendaftar', 'tanggal'))
            ->download('laporan_pendaftar_ekstrakurikuler.pdf');
    }
}