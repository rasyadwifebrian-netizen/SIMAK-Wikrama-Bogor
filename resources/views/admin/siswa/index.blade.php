@extends('layouts.app')

@section('title', 'Data Siswa')
@section('header', 'Manajemen Data Siswa')
@section('subheader', 'Kelola data siswa beserta filter berdasarkan Jurusan dan Rayon')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <!-- Filter & Actions Bar -->
    <div class="p-6 border-b border-slate-200 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-wikrama-navy">Daftar Siswa Aktif</h2>
                <p class="text-xs text-slate-500">Menampilkan {{ $siswas->total() }} siswa terdaftar di sistem.</p>
            </div>
            <a href="{{ route('admin.siswa.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-wikrama-navy hover:bg-wikrama-navy-light text-white text-sm font-bold shadow-sm transition">
                <span>+ Tambah Siswa</span>
            </a>
        </div>

        <form action="{{ route('admin.siswa.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            <div class="lg:col-span-5">
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari NIS, nama lengkap, atau rombel..."
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none">
            </div>
            <div class="lg:col-span-3">
                <select name="jurusan_id"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none bg-white">
                    <option value="">Semua Jurusan</option>
                    @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}" @selected((string) $jurusanId === (string) $jurusan->id)>
                            {{ $jurusan->kode_jurusan }} — {{ $jurusan->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <select name="rayon_id"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none bg-white">
                    <option value="">Semua Rayon</option>
                    @foreach($rayons as $rayon)
                        <option value="{{ $rayon->id }}" @selected((string) $rayonId === (string) $rayon->id)>
                            {{ $rayon->nama_rayon }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl bg-wikrama-gold hover:bg-amber-400 text-wikrama-navy-dark text-sm font-bold transition">
                    Filter
                </button>
                @if($search !== '' || $jurusanId || $rayonId)
                    <a href="{{ route('admin.siswa.index') }}"
                       class="px-3 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3.5">NIS</th>
                    <th class="px-6 py-3.5">Nama Siswa & Email</th>
                    <th class="px-6 py-3.5 text-center">L/P</th>
                    <th class="px-6 py-3.5">Jurusan</th>
                    <th class="px-6 py-3.5">Rombel</th>
                    <th class="px-6 py-3.5">Rayon</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($siswas as $siswa)
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-6 py-4 font-mono font-bold text-wikrama-navy">{{ $siswa->nis }}</td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-800">{{ $siswa->nama_lengkap }}</div>
                            <div class="text-xs text-slate-500">{{ $siswa->user->email ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $siswa->jenis_kelamin === 'L' ? 'bg-blue-50 text-blue-700' : 'bg-pink-50 text-pink-700' }}">
                                {{ $siswa->jenis_kelamin }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-lg bg-wikrama-navy text-wikrama-gold text-xs font-bold">
                                {{ $siswa->jurusan->kode_jurusan }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-700">{{ $siswa->rombel }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-slate-800">{{ $siswa->rayon->nama_rayon }}</div>
                            <div class="text-[11px] text-slate-500">{{ $siswa->rayon->pembimbing_rayon }}</div>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.siswa.edit', $siswa) }}"
                               class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.siswa.destroy', $siswa) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus siswa {{ $siswa->nama_lengkap }} beserta akun loginnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                            Tidak ditemukan data siswa yang sesuai dengan kriteria pencarian/filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($siswas->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $siswas->links() }}
        </div>
    @endif
</div>
@endsection
