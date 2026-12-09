<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\NilaiBatchRequest;
use App\Http\Requests\Guru\NilaiUpdateRequest;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NilaiController extends Controller
{
    /**
     * Halaman pilih Mapel & Rombel untuk input/edit nilai siswa secara langsung.
     */
    public function index(Request $request): View
    {
        $mapels = Mapel::orderBy('kode_mapel')->get();
        $rombels = Siswa::select('rombel')->distinct()->orderBy('rombel')->pluck('rombel');

        $selectedMapelId = $request->query('mapel_id');
        $selectedRombel = $request->query('rombel');

        $selectedMapel = $selectedMapelId ? Mapel::find($selectedMapelId) : null;
        $siswas = collect();
        $existingNilais = collect();

        if ($selectedMapel && $selectedRombel) {
            $siswas = Siswa::with(['jurusan', 'rayon'])
                ->where('rombel', $selectedRombel)
                ->orderBy('nama_lengkap')
                ->get();

            $existingNilais = Nilai::where('mapel_id', $selectedMapel->id)
                ->whereIn('siswa_id', $siswas->pluck('id'))
                ->get()
                ->keyBy('siswa_id');
        }

        return view('guru.nilai.index', compact(
            'mapels',
            'rombels',
            'selectedMapelId',
            'selectedRombel',
            'selectedMapel',
            'siswas',
            'existingNilais'
        ));
    }

    /**
     * Simpan atau perbarui nilai Tugas, UTS, dan UAS untuk satu rombel & mapel.
     */
    public function storeBatch(NilaiBatchRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $mapel = Mapel::findOrFail($validated['mapel_id']);
        $guruId = $request->user()->id;
        $savedCount = 0;

        DB::transaction(function () use ($validated, $mapel, $guruId, &$savedCount) {
            foreach ($validated['nilai'] as $row) {
                $hasAnyInput = $row['nilai_tugas'] !== null
                    || $row['nilai_uts'] !== null
                    || $row['nilai_uas'] !== null;

                if (! $hasAnyInput) {
                    continue;
                }

                $tugas = (float) ($row['nilai_tugas'] ?? 0);
                $uts = (float) ($row['nilai_uts'] ?? 0);
                $uas = (float) ($row['nilai_uas'] ?? 0);

                $nilaiAkhir = Nilai::hitungNilaiAkhir($tugas, $uts, $uas);
                $keterangan = Nilai::tentukanKeterangan($nilaiAkhir, $mapel->kkm);

                Nilai::updateOrCreate(
                    [
                        'siswa_id' => $row['siswa_id'],
                        'mapel_id' => $mapel->id,
                    ],
                    [
                        'guru_id' => $guruId,
                        'nilai_tugas' => $tugas,
                        'nilai_uts' => $uts,
                        'nilai_uas' => $uas,
                        'nilai_akhir' => $nilaiAkhir,
                        'keterangan' => $keterangan,
                    ]
                );

                $savedCount++;
            }
        });

        if ($savedCount === 0) {
            return redirect()
                ->route('guru.nilai.index', [
                    'mapel_id' => $mapel->id,
                    'rombel' => $validated['rombel'],
                ])
                ->with('error', 'Belum ada nilai yang diisi. Silakan masukkan minimal satu nilai siswa.');
        }

        return redirect()
            ->route('guru.nilai.index', [
                'mapel_id' => $mapel->id,
                'rombel' => $validated['rombel'],
            ])
            ->with('success', "Berhasil menyimpan {$savedCount} data nilai untuk mapel {$mapel->nama_mapel} ({$validated['rombel']}).");
    }

    /**
     * Halaman edit satu entri nilai siswa.
     */
    public function edit(Nilai $nilai): View
    {
        $nilai->load(['siswa.jurusan', 'siswa.rayon', 'mapel']);

        return view('guru.nilai.edit', compact('nilai'));
    }

    /**
     * Perbarui satu entri nilai siswa dan hitung ulang nilai akhir & ketuntasan.
     */
    public function update(NilaiUpdateRequest $request, Nilai $nilai): RedirectResponse
    {
        $nilai->load('mapel');
        $data = $request->validated();

        $tugas = (float) $data['nilai_tugas'];
        $uts = (float) $data['nilai_uts'];
        $uas = (float) $data['nilai_uas'];
        $nilaiAkhir = Nilai::hitungNilaiAkhir($tugas, $uts, $uas);
        $keterangan = Nilai::tentukanKeterangan($nilaiAkhir, $nilai->mapel->kkm);

        $nilai->update([
            'guru_id' => $request->user()->id,
            'nilai_tugas' => $tugas,
            'nilai_uts' => $uts,
            'nilai_uas' => $uas,
            'nilai_akhir' => $nilaiAkhir,
            'keterangan' => $keterangan,
        ]);

        return redirect()->route('guru.nilai.rekap', ['mapel_id' => $nilai->mapel_id])
            ->with('success', 'Nilai siswa berhasil diperbarui.');
    }

    /**
     * Hapus entri nilai siswa.
     */
    public function destroy(Nilai $nilai): RedirectResponse
    {
        $mapelId = $nilai->mapel_id;
        $nilai->delete();

        return redirect()->route('guru.nilai.rekap', ['mapel_id' => $mapelId])
            ->with('success', 'Data nilai siswa berhasil dihapus.');
    }

    /**
     * Rekapitulasi nilai per mata pelajaran dan rombel.
     */
    public function rekap(Request $request): View
    {
        $mapels = Mapel::orderBy('kode_mapel')->get();
        $rombels = Siswa::select('rombel')->distinct()->orderBy('rombel')->pluck('rombel');

        $mapelId = $request->query('mapel_id');
        $rombel = $request->query('rombel');
        $keterangan = $request->query('keterangan');

        $query = Nilai::with(['siswa.jurusan', 'siswa.rayon', 'mapel', 'guru'])
            ->when($mapelId, fn ($q) => $q->where('mapel_id', $mapelId))
            ->when($rombel, fn ($q) => $q->whereHas('siswa', fn ($sq) => $sq->where('rombel', $rombel)))
            ->when($keterangan, fn ($q) => $q->where('keterangan', $keterangan));

        $allMatching = (clone $query)->get();
        $summary = [
            'total' => $allMatching->count(),
            'tuntas' => $allMatching->where('keterangan', 'Tuntas')->count(),
            'remedial' => $allMatching->where('keterangan', 'Belum Tuntas')->count(),
            'rata_rata' => $allMatching->count() > 0 ? round((float) $allMatching->avg('nilai_akhir'), 2) : 0,
            'tertinggi' => $allMatching->count() > 0 ? round((float) $allMatching->max('nilai_akhir'), 2) : 0,
            'terendah' => $allMatching->count() > 0 ? round((float) $allMatching->min('nilai_akhir'), 2) : 0,
        ];

        $nilais = $query->orderBy('mapel_id')
            ->orderByDesc('nilai_akhir')
            ->paginate(15)
            ->withQueryString();

        return view('guru.nilai.rekap', compact(
            'mapels',
            'rombels',
            'mapelId',
            'rombel',
            'keterangan',
            'nilais',
            'summary'
        ));
    }

    /**
     * Daftar jadwal mengajar guru yang sedang login.
     */
    public function jadwal(Request $request): View
    {
        $jadwals = Jadwal::with(['mapel', 'jurusan'])
            ->where('guru_id', $request->user()->id)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get();

        return view('guru.jadwal.index', compact('jadwals'));
    }
}
