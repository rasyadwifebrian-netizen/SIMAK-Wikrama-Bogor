@extends('layouts.app')

@section('title', 'Rekapitulasi Nilai')
@section('header', 'Rekapitulasi Nilai Mata Pelajaran')
@section('subheader', 'Pantau capaian nilai akhir dan status ketuntasan siswa')

@section('content')
<!-- Filter Bar -->
<div class="no-print bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
    <form action="{{ route('guru.nilai.rekap') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-4">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Mata Pelajaran</label>
            <select name="mapel_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                <option value="">Semua Mata Pelajaran</option>
                @foreach($mapels as $mapel)
                    <option value="{{ $mapel->id }}" @selected((string) $mapelId === (string) $mapel->id)>
                        {{ $mapel->kode_mapel }} — {{ $mapel->nama_mapel }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-3">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Rombel</label>
            <select name="rombel" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                <option value="">Semua Rombel</option>
                @foreach($rombels as $r)
                    <option value="{{ $r }}" @selected($rombel === $r)>{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-3">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Status Ketuntasan</label>
            <select name="keterangan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                <option value="">Semua Status</option>
                <option value="Tuntas" @selected($keterangan === 'Tuntas')>Tuntas</option>
                <option value="Belum Tuntas" @selected($keterangan === 'Belum Tuntas')>Belum Tuntas</option>
            </select>
        </div>
        <div class="lg:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-wikrama-navy text-white text-sm font-bold hover:bg-wikrama-navy-light transition">
                Filter
            </button>
            <button type="button" onclick="window.print()" class="px-3.5 py-2.5 rounded-xl bg-wikrama-gold hover:bg-amber-400 text-wikrama-navy-dark text-sm font-bold transition" title="Cetak Rekap">
                Cetak
            </button>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase">Total Data</p>
        <p class="text-2xl font-extrabold text-wikrama-navy mt-1">{{ $summary['total'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase">Rata-rata</p>
        <p class="text-2xl font-extrabold text-wikrama-navy mt-1">{{ number_format($summary['rata_rata'], 2) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase">Tertinggi / Terendah</p>
        <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ number_format($summary['tertinggi'], 1) }} / {{ number_format($summary['terendah'], 1) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase">Tuntas</p>
        <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $summary['tuntas'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase">Belum Tuntas</p>
        <p class="text-2xl font-extrabold text-red-600 mt-1">{{ $summary['remedial'] }}</p>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Siswa</th>
                    <th class="px-5 py-3.5">Rombel</th>
                    <th class="px-5 py-3.5">Mata Pelajaran</th>
                    <th class="px-4 py-3.5 text-center">KKM</th>
                    <th class="px-4 py-3.5 text-center">Tugas</th>
                    <th class="px-4 py-3.5 text-center">UTS</th>
                    <th class="px-4 py-3.5 text-center">UAS</th>
                    <th class="px-4 py-3.5 text-center">Akhir</th>
                    <th class="px-4 py-3.5 text-center">Keterangan</th>
                    <th class="no-print px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($nilais as $nilai)
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-slate-800">{{ $nilai->siswa->nama_lengkap }}</div>
                            <div class="text-xs font-mono text-slate-500">{{ $nilai->siswa->nis }}</div>
                        </td>
                        <td class="px-5 py-3.5 font-medium text-slate-700">{{ $nilai->siswa->rombel }}</td>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-wikrama-navy">{{ $nilai->mapel->nama_mapel }}</div>
                            <div class="text-xs text-slate-400">Guru: {{ $nilai->guru->name }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-center font-semibold text-slate-600">{{ $nilai->mapel->kkm }}</td>
                        <td class="px-4 py-3.5 text-center">{{ number_format($nilai->nilai_tugas, 1) }}</td>
                        <td class="px-4 py-3.5 text-center">{{ number_format($nilai->nilai_uts, 1) }}</td>
                        <td class="px-4 py-3.5 text-center">{{ number_format($nilai->nilai_uas, 1) }}</td>
                        <td class="px-4 py-3.5 text-center font-extrabold text-wikrama-navy">{{ number_format($nilai->nilai_akhir, 2) }}</td>
                        <td class="px-4 py-3.5 text-center">
                            @if($nilai->keterangan === 'Tuntas')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Tuntas</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Belum Tuntas</span>
                            @endif
                        </td>
                        <td class="no-print px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                            <a href="{{ route('guru.nilai.edit', $nilai) }}"
                               class="inline-flex items-center px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold">
                                Edit
                            </a>
                            <form action="{{ route('guru.nilai.destroy', $nilai) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus data nilai siswa ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-6 py-10 text-center text-slate-500">Belum ada data nilai yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($nilais->hasPages())
        <div class="no-print px-6 py-4 border-t border-slate-200">
            {{ $nilais->links() }}
        </div>
    @endif
</div>
@endsection
