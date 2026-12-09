<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GuruRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $gurus = User::where('role', 'guru')
            ->withCount('nilaisDiberikan')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('nis_nip', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.guru.index', compact('gurus', 'search'));
    }

    public function create(): View
    {
        return view('admin.guru.create');
    }

    public function store(GuruRequest $request): RedirectResponse
    {
        $data = $request->validated();

        User::create([
            'name' => $data['name'],
            'nis_nip' => $data['nis_nip'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'guru',
        ]);

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru dan akun login berhasil dibuat.');
    }

    public function edit(User $guru): View
    {
        abort_unless($guru->isGuru(), 404);

        return view('admin.guru.edit', compact('guru'));
    }

    public function update(GuruRequest $request, User $guru): RedirectResponse
    {
        abort_unless($guru->isGuru(), 404);

        $data = $request->validated();

        $payload = [
            'name' => $data['name'],
            'nis_nip' => $data['nis_nip'],
            'email' => $data['email'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $guru->update($payload);

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(User $guru): RedirectResponse
    {
        abort_unless($guru->isGuru(), 404);

        if ($guru->nilaisDiberikan()->exists()) {
            return redirect()->route('admin.guru.index')
                ->with('error', 'Data guru tidak dapat dihapus karena masih memiliki riwayat input nilai siswa.');
        }

        $guru->delete();

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}
