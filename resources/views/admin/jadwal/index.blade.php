@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')
@section('header', 'Manajemen Jadwal Pelajaran')
@section('subheader', 'Kelola jadwal kegiatan belajar mengajar SMK Wikrama Bogor')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form action="{{ route('admin.jadwal.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <select name="hari"
                    class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:border-wikrama-navy outline-none">
                <option value="">Semua Hari</option>
                @foreach($hariList as $item)
                    <option value="{{ $item }}" @selected($hari === $item)>{{ $item }}</option>
                @endforeach
            </select>
            <select name="jurusan_id"
                    class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:border-wikrama-navy outline-none">
                <option value="">Semua Jurusan</option>
                @foreach($jurusans as $jurusan)
                    <option value="{{ $jurusan->id }}" @selected((string) $jurusanId === (string) $jurusan->id)>
                        {{ $jurusan->kode_jurusan }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-wikrama-gold hover:bg-amber-400 text-wikrama-navy-dark text-sm font-bold transition">
                Filter
            </button>
            @if($hari || $jurusanId)
                <a href="{{ route('admin.jadwal.index') }}" class="px-3 py-2 text-sm text-slate-500 hover:text-slate-800">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.jadwal.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-wikrama-navy hover:bg-wikrama-navy-light text-white text-sm font-bold shadow-sm transition">
            <span>+ Tambah Jadwal</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3.5">Hari & Waktu</th>
                    <th class="px-6 py-3.5">Mata Pelajaran</th>
                    <th class="px-6 py-3.5">Rombel & Jurusan</th>
                    <th class="px-6 py-3.5">Guru Pengampu</th>
                    <th class="px-6 py-3.5">Ruangan</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($jadwals as $jadwal)
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-bold text-wikrama-navy">{{ $jadwal->hari }}</div>
                            <div class="text-xs text-slate-500 font-mono">
                                {{ substr($jadwal->jam_mulai, 0, 5) }} – {{ substr($jadwal->jam_selesai, 0, 5) }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-800">{{ $jadwal->mapel->nama_mapel }}</div>
                            <div class="text-xs text-slate-500">{{ $jadwal->mapel->kode_mapel }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-0.5 rounded bg-wikrama-navy text-wikrama-gold text-xs font-bold mr-1">{{ $jadwal->jurusan->kode_jurusan }}</span>
                            <span class="font-semibold text-slate-700">{{ $jadwal->rombel }}</span>
                        </td>
                        <td class="px-6 py-4 text-slate-700">{{ $jadwal->guru->name }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $jadwal->ruangan ?? '-' }}</td>
                        <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.jadwal.edit', $jadwal) }}"
                               class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.jadwal.destroy', $jadwal) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus jadwal ini?')">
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
                        <td colspan="6" class="px-6 py-10 text-center text-slate-500">Belum ada jadwal pelajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($jadwals->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $jadwals->links() }}
        </div>
    @endif
</div>
@endsection
