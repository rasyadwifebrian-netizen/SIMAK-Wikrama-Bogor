<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $siswa = $user->siswa()->with(['jurusan', 'rayon', 'nilais.mapel'])->firstOrFail();

        $nilais = $siswa->nilais;
        $totalMapelDinilai = $nilais->count();
        $rataRata = $totalMapelDinilai > 0 ? round((float) $nilais->avg('nilai_akhir'), 2) : 0;
        $jumlahTuntas = $nilais->where('keterangan', 'Tuntas')->count();
        $jumlahRemedial = $nilais->where('keterangan', 'Belum Tuntas')->count();

        $jadwals = Jadwal::with(['mapel', 'guru'])
            ->where('rombel', $siswa->rombel)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get();

        return view('siswa.dashboard', compact(
            'user',
            'siswa',
            'totalMapelDinilai',
            'rataRata',
            'jumlahTuntas',
            'jumlahRemedial',
            'jadwals'
        ));
    }
}
