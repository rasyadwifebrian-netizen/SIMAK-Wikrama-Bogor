<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiswaRequest;
use App\Models\Jurusan;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $jurusanId = $request->query('jurusan_id');
        $rayonId = $request->query('rayon_id');

        $siswas = Siswa::with(['user', 'jurusan', 'rayon'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('rombel', 'like', "%{$search}%");
                });
            })
            ->when($jurusanId, fn ($query) => $query->where('jurusan_id', $jurusanId))
            ->when($rayonId, fn ($query) => $query->where('rayon_id', $rayonId))
            ->orderBy('rombel')
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        $jurusans = Jurusan::orderBy('kode_jurusan')->get();
        $rayons = Rayon::orderBy('nama_rayon')->get();

        return view('admin.siswa.index', compact(
            'siswas',
            'jurusans',
            'rayons',
            'search',
            'jurusanId',
            'rayonId'
        ));
    }

    public function create(): View
    {
        $jurusans = Jurusan::orderBy('kode_jurusan')->get();
        $rayons = Rayon::orderBy('nama_rayon')->get();

        return view('admin.siswa.create', compact('jurusans', 'rayons'));
    }

    public function store(SiswaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $plainPassword = ! empty($data['password']) ? $data['password'] : 'password';

        DB::transaction(function () use ($data, $plainPassword) {
            $user = User::create([
                'name' => $data['nama_lengkap'],
                'email' => $data['email'],
                'password' => Hash::make($plainPassword),
                'role' => 'siswa',
                'nis_nip' => $data['nis'],
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nis' => $data['nis'],
                'nama_lengkap' => $data['nama_lengkap'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'jurusan_id' => $data['jurusan_id'],
                'rayon_id' => $data['rayon_id'],
                'rombel' => strtoupper($data['rombel']),
            ]);
        });

        return redirect()->route('admin.siswa.index')
            ->with('success', "Data siswa dan akun login (password: {$plainPassword}) berhasil dibuat.");
    }

    public function edit(Siswa $siswa): View
    {
        $siswa->load('user');
        $jurusans = Jurusan::orderBy('kode_jurusan')->get();
        $rayons = Rayon::orderBy('nama_rayon')->get();

        return view('admin.siswa.edit', compact('siswa', 'jurusans', 'rayons'));
    }

    public function update(SiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $siswa) {
            $userPayload = [
                'name' => $data['nama_lengkap'],
                'email' => $data['email'],
                'nis_nip' => $data['nis'],
            ];

            if (! empty($data['password'])) {
                $userPayload['password'] = Hash::make($data['password']);
            }

            $siswa->user->update($userPayload);

            $siswa->update([
                'nis' => $data['nis'],
                'nama_lengkap' => $data['nama_lengkap'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'jurusan_id' => $data['jurusan_id'],
                'rayon_id' => $data['rayon_id'],
                'rombel' => strtoupper($data['rombel']),
            ]);
        });

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa dan akun pengguna berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        DB::transaction(function () use ($siswa) {
            $user = $siswa->user;
            $siswa->delete();
            $user?->delete();
        });

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa beserta akun loginnya berhasil dihapus.');
    }
}
