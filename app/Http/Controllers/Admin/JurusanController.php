<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JurusanRequest;
use App\Models\Jurusan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JurusanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $jurusans = Jurusan::withCount('siswas')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('kode_jurusan', 'like', "%{$search}%")
                    ->orWhere('nama_jurusan', 'like', "%{$search}%");
            })
            ->orderBy('kode_jurusan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.jurusan.index', compact('jurusans', 'search'));
    }

    public function create(): View
    {
        return view('admin.jurusan.create');
    }

    public function store(JurusanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['kode_jurusan'] = strtoupper($data['kode_jurusan']);

        Jurusan::create($data);

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function edit(Jurusan $jurusan): View
    {
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function update(JurusanRequest $request, Jurusan $jurusan): RedirectResponse
    {
        $data = $request->validated();
        $data['kode_jurusan'] = strtoupper($data['kode_jurusan']);

        $jurusan->update($data);

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Data jurusan berhasil diperbarui.');
    }

    public function destroy(Jurusan $jurusan): RedirectResponse
    {
        if ($jurusan->siswas()->exists()) {
            return redirect()->route('admin.jurusan.index')
                ->with('error', 'Jurusan tidak dapat dihapus karena masih memiliki data siswa.');
        }

        $jurusan->delete();

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Data jurusan berhasil dihapus.');
    }
}
