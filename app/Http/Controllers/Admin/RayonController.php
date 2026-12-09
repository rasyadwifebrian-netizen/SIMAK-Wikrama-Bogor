<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RayonRequest;
use App\Models\Rayon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RayonController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $rayons = Rayon::withCount('siswas')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama_rayon', 'like', "%{$search}%")
                    ->orWhere('pembimbing_rayon', 'like', "%{$search}%");
            })
            ->orderBy('nama_rayon')
            ->paginate(10)
            ->withQueryString();

        return view('admin.rayon.index', compact('rayons', 'search'));
    }

    public function create(): View
    {
        return view('admin.rayon.create');
    }

    public function store(RayonRequest $request): RedirectResponse
    {
        Rayon::create($request->validated());

        return redirect()->route('admin.rayon.index')
            ->with('success', 'Data rayon berhasil ditambahkan.');
    }

    public function edit(Rayon $rayon): View
    {
        return view('admin.rayon.edit', compact('rayon'));
    }

    public function update(RayonRequest $request, Rayon $rayon): RedirectResponse
    {
        $rayon->update($request->validated());

        return redirect()->route('admin.rayon.index')
            ->with('success', 'Data rayon berhasil diperbarui.');
    }

    public function destroy(Rayon $rayon): RedirectResponse
    {
        if ($rayon->siswas()->exists()) {
            return redirect()->route('admin.rayon.index')
                ->with('error', 'Rayon tidak dapat dihapus karena masih memiliki data siswa.');
        }

        $rayon->delete();

        return redirect()->route('admin.rayon.index')
            ->with('success', 'Data rayon berhasil dihapus.');
    }
}
