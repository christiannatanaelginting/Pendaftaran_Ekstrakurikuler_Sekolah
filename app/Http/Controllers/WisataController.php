<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class WisataController extends Controller
{
    public function index()
    {
        $wisataList = Wisata::all();
        return view('wisata.index', compact('wisataList'));
    }

    public function show($id)
    {
        $wisata = Wisata::findOrFail($id);
        return view('wisata.show', compact('wisata'));
    }

    public function pesan($id)
    {
        $wisata = Wisata::findOrFail($id);
        return view('wisata.pesan', compact('wisata'));
    }

    public function storePemesanan(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nomor_identitas' => 'required|string|max:20',
            'no_hp' => 'required|string|max:15',
            'wisata_id' => 'required|exists:wisata,id',
            'tanggal_kunjungan' => 'required|date|after:today',
            'pengunjung_dewasa' => 'required|integer|min:1',
            'pengunjung_anak' => 'required|integer|min:0',
            'setuju_syarat' => 'required|accepted'
        ]);

        $wisata = Wisata::findOrFail($request->wisata_id);
        
        $totalDewasa = $request->pengunjung_dewasa * $wisata->harga_dewasa;
        $totalAnak = $request->pengunjung_anak * $wisata->harga_anak;
        $totalBayar = $totalDewasa + $totalAnak;

        $pemesanan = Pemesanan::create([
            'nama_lengkap' => $request->nama_lengkap,
            'nomor_identitas' => $request->nomor_identitas,
            'no_hp' => $request->no_hp,
            'wisata_id' => $request->wisata_id,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'pengunjung_dewasa' => $request->pengunjung_dewasa,
            'pengunjung_anak' => $request->pengunjung_anak,
            'harga_tiket' => $wisata->harga_dewasa,
            'total_bayar' => $totalBayar,
            'setuju_syarat' => $request->has('setuju_syarat')
        ]);

        return view('wisata.sukses', compact('pemesanan'));
    }
}
