<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = $request->user()->siswa()->with(['jurusan', 'rayon'])->firstOrFail();

        $nilais = $siswa->nilais()
            ->with(['mapel', 'guru'])
            ->get()
            ->sortBy(fn ($nilai) => $nilai->mapel->kode_mapel)
            ->values();

        $summary = [
            'total_mapel' => $nilais->count(),
            'tuntas' => $nilais->where('keterangan', 'Tuntas')->count(),
            'remedial' => $nilais->where('keterangan', 'Belum Tuntas')->count(),
            'rata_rata' => $nilais->count() > 0 ? round((float) $nilais->avg('nilai_akhir'), 2) : 0,
        ];

        return view('siswa.nilai.index', compact('siswa', 'nilais', 'summary'));
    }
}
