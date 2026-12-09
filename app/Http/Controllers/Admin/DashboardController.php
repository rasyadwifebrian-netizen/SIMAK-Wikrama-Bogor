<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Jurusan;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_siswa' => Siswa::count(),
            'total_guru' => User::where('role', 'guru')->count(),
            'total_jurusan' => Jurusan::count(),
            'total_rayon' => Rayon::count(),
            'total_mapel' => Mapel::count(),
            'total_nilai' => Nilai::count(),
            'total_jadwal' => Jadwal::count(),
            'nilai_tuntas' => Nilai::where('keterangan', 'Tuntas')->count(),
            'nilai_remedial' => Nilai::where('keterangan', 'Belum Tuntas')->count(),
        ];

        $jurusanDistribution = Jurusan::withCount('siswas')
            ->orderByDesc('siswas_count')
            ->get();

        $rayonDistribution = Rayon::withCount('siswas')
            ->orderByDesc('siswas_count')
            ->get();

        $recentSiswas = Siswa::with(['jurusan', 'rayon'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'jurusanDistribution',
            'rayonDistribution',
            'recentSiswas'
        ));
    }
}
