<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ekstrakurikuler;

class EkstrakurikulerController extends Controller
{
    // Menampilkan semua ekstrakurikuler di halaman utama
    public function index()
    {
        $ekskulList = Ekstrakurikuler::all();
        return view('ekstrakurikuler.index', compact('ekskulList'));
    }

    // Menampilkan detail ekstrakurikuler (opsional)
    public function show($id)
    {
        $ekskul = Ekstrakurikuler::findOrFail($id);
        return view('ekstrakurikuler.show', compact('ekskul'));
    }
}
