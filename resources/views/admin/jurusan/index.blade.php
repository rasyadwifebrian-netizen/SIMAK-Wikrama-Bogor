@extends('layouts.app')

@section('title', 'Data Jurusan')
@section('header', 'Manajemen Data Jurusan')
@section('subheader', 'Kelola program keahlian SMK Wikrama Bogor')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('admin.jurusan.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari kode atau nama jurusan..."
                   class="w-full sm:w-72 px-4 py-2 rounded-xl border border-slate-300 text-sm focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none">
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition">
                Cari
            </button>
            @if($search !== '')
                <a href="{{ route('admin.jurusan.index') }}" class="px-3 py-2 text-sm text-slate-500 hover:text-slate-800">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.jurusan.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-wikrama-navy hover:bg-wikrama-navy-light text-white text-sm font-bold shadow-sm transition">
            <span>+ Tambah Jurusan</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3.5 w-16">No</th>
                    <th class="px-6 py-3.5">Kode Jurusan</th>
                    <th class="px-6 py-3.5">Nama Jurusan / Program Keahlian</th>
                    <th class="px-6 py-3.5 text-center">Jumlah Siswa</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($jurusans as $index => $jurusan)
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-6 py-4 text-slate-500">{{ $jurusans->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-lg bg-wikrama-navy text-wikrama-gold font-bold text-xs">{{ $jurusan->kode_jurusan }}</span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $jurusan->nama_jurusan }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">{{ $jurusan->siswas_count }} Siswa</span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.jurusan.edit', $jurusan) }}"
                               class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.jurusan.destroy', $jurusan) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus jurusan {{ $jurusan->nama_jurusan }}?')">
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
                        <td colspan="5" class="px-6 py-10 text-center text-slate-500">Data jurusan belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($jurusans->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $jurusans->links() }}
        </div>
    @endif
</div>
@endsection
