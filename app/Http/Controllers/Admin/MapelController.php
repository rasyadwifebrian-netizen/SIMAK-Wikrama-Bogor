<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MapelRequest;
use App\Models\Mapel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MapelController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $mapels = Mapel::withCount('nilais')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('kode_mapel', 'like', "%{$search}%")
                    ->orWhere('nama_mapel', 'like', "%{$search}%");
            })
            ->orderBy('kode_mapel')
            ->paginate(10)
            ->withQueryString();

        return view('admin.mapel.index', compact('mapels', 'search'));
    }

    public function create(): View
    {
        return view('admin.mapel.create');
    }

    public function store(MapelRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['kode_mapel'] = strtoupper($data['kode_mapel']);

        Mapel::create($data);

        return redirect()->route('admin.mapel.index')
            ->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    public function edit(Mapel $mapel): View
    {
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(MapelRequest $request, Mapel $mapel): RedirectResponse
    {
        $data = $request->validated();
        $data['kode_mapel'] = strtoupper($data['kode_mapel']);

        $mapel->update($data);

        return redirect()->route('admin.mapel.index')
            ->with('success', 'Data mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Mapel $mapel): RedirectResponse
    {
        if ($mapel->nilais()->exists()) {
            return redirect()->route('admin.mapel.index')
                ->with('error', 'Mata pelajaran tidak dapat dihapus karena sudah memiliki data nilai siswa.');
        }

        $mapel->delete();

        return redirect()->route('admin.mapel.index')
            ->with('success', 'Data mata pelajaran berhasil dihapus.');
    }
}
