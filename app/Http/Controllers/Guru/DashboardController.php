<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $guru = $request->user();

        $mapels = Mapel::withCount([
            'nilais',
            'nilais as nilais_tuntas_count' => fn ($q) => $q->where('keterangan', 'Tuntas'),
            'nilais as nilais_remedial_count' => fn ($q) => $q->where('keterangan', 'Belum Tuntas'),
        ])->orderBy('kode_mapel')->get();

        $totalSiswa = Siswa::count();
        $totalNilaiDiinputGuru = Nilai::where('guru_id', $guru->id)->count();
        $totalSiswaDinilai = Nilai::where('guru_id', $guru->id)->distinct('siswa_id')->count('siswa_id');
        $totalTuntas = Nilai::where('guru_id', $guru->id)->where('keterangan', 'Tuntas')->count();
        $totalRemedial = Nilai::where('guru_id', $guru->id)->where('keterangan', 'Belum Tuntas')->count();

        $jadwals = Jadwal::with(['mapel', 'jurusan'])
            ->where('guru_id', $guru->id)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get();

        return view('guru.dashboard', compact(
            'guru',
            'mapels',
            'totalSiswa',
            'totalNilaiDiinputGuru',
            'totalSiswaDinilai',
            'totalTuntas',
            'totalRemedial',
            'jadwals'
        ));
    }
}
