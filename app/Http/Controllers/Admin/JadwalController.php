<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JadwalRequest;
use App\Models\Jadwal;
use App\Models\Jurusan;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $hari = $request->query('hari');
        $jurusanId = $request->query('jurusan_id');

        $jadwals = Jadwal::with(['mapel', 'guru', 'jurusan'])
            ->when($hari, fn ($q) => $q->where('hari', $hari))
            ->when($jurusanId, fn ($q) => $q->where('jurusan_id', $jurusanId))
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->paginate(12)
            ->withQueryString();

        $jurusans = Jurusan::orderBy('kode_jurusan')->get();
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('admin.jadwal.index', compact('jadwals', 'jurusans', 'hariList', 'hari', 'jurusanId'));
    }

    public function create(): View
    {
        return view('admin.jadwal.create', $this->formOptions());
    }

    public function store(JadwalRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['rombel'] = strtoupper($data['rombel']);

        Jadwal::create($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal): View
    {
        return view('admin.jadwal.edit', array_merge(['jadwal' => $jadwal], $this->formOptions()));
    }

    public function update(JadwalRequest $request, Jadwal $jadwal): RedirectResponse
    {
        $data = $request->validated();
        $data['rombel'] = strtoupper($data['rombel']);

        $jadwal->update($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    private function formOptions(): array
    {
        return [
            'mapels' => Mapel::orderBy('nama_mapel')->get(),
            'gurus' => User::where('role', 'guru')->orderBy('name')->get(),
            'jurusans' => Jurusan::orderBy('kode_jurusan')->get(),
            'hariList' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
        ];
    }
}
