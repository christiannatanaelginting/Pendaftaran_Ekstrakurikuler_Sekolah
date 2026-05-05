<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EkskulPendaftar;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EkskulPendaftarController extends Controller
{
    public function index(Request $request)
    {
        // Jika route mengandung 'admin', tampilkan semua data (untuk admin)
        if ($request->is('admin/*')) {
            $query = EkskulPendaftar::with('user');
            if ($request->q) {
                $q = $request->q;
                $query->where(function($sub) use ($q) {
                    $sub->where('ekskul', 'like', "%$q%")
                        ->orWhere('kelas', 'like', "%$q%")
                        ->orWhere('tahun_ajaran', 'like', "%$q%")
                        ->orWhereHas('user', function($u) use ($q) {
                            $u->where('name', 'like', "%$q%")
                              ->orWhere('email', 'like', "%$q%") ;
                        });
                });
            }
            $data = $query->get();
            return view('admin.pendaftar.index', compact('data'));
        } else {
            // Untuk siswa, hanya tampilkan data milik user login
            $pendaftar = EkskulPendaftar::with('user')->where('user_id', Auth::id())->get();
            return view('pendaftar.index', ['data' => $pendaftar]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'ekskul' => 'required|string|max:255',
        ]);

        try {
            $user = Auth::user();
            // Otomatis isi semester & tahun ajaran (bisa juga dari config atau input admin)
            $semester = 'Ganjil'; // Atur logika otomatis jika perlu
            $tahunAjaran = '2025/2026'; // Atur logika otomatis jika perlu

            $pendaftar = EkskulPendaftar::create([
                'user_id' => $user->id,
                'ekskul' => $request->ekskul,
                'kelas' => $user->kelas,
                'name' => $user->name ?? '-',
                'status' => 'aktif',
                'tanggal_daftar' => now(),
                'semester' => $semester,
                'tahun_ajaran' => $tahunAjaran,
            ]);
            Log::info('Pendaftar ekskul berhasil disimpan', ['pendaftar' => $pendaftar]);
            if ($request->ajax()) {
                return response()->json(['success' => true]);
            }
            return redirect()->route('daftar.saya')->with('success', 'Kamu telah bergabung di ekskul yang dipilih!');
        } catch (\Exception $e) {
            Log::error('Gagal daftar ekskul', ['error' => $e->getMessage()]);
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Gagal mendaftar: ' . $e->getMessage());
        }
    }

    // Tambahan: method untuk nonaktifkan semua pendaftar per semester
    public function nonaktifkanSemuaPendaftarPeriode($semester, $tahunAjaran)
    {
        EkskulPendaftar::where('semester', $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->where('status', 'aktif')
            ->update([
                'status' => 'nonaktif',
                'tanggal_nonaktif' => now(),
            ]);
        return back()->with('success', 'Semua pendaftar semester ini sudah dinonaktifkan.');
    }

    public function destroy($id)
    {
        $pendaftar = EkskulPendaftar::findOrFail($id);
        $pendaftar->delete();
        return redirect()->back()->with('success', 'Data pendaftar berhasil dihapus.');
    }
}
