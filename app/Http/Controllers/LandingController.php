<?php
namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function index()
    {
        $user = null;
        if (Auth::check()) {
            $user = User::with('registrations')->find(Auth::id());
        }
        $ekskulList = \App\Models\Ekstrakurikuler::all();
        return view('landing', compact('user', 'ekskulList'));
    }

    public function getStats()
    {
        return response()->json([
            'totalEkskul' => Ekstrakurikuler::count(),
            'totalPeserta' => \App\Models\Registration::distinct('user_id')->count('user_id'),
            'totalPembina' => User::where('role', 'mentor')->count(),
            'totalPrestasi' => 35 // Ganti dengan query jika punya tabel prestasi
        ]);
    }

    public function getEkstrakurikuler()
    {
        $data = Ekstrakurikuler::withCount(['registrations as participants' => function ($query) {
            $query->where('status', 'approved');
        }])->get();

        return response()->json($data);
    }
}
?>
