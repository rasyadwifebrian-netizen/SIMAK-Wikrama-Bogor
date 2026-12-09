@extends('layouts.app')

@section('title', 'Transkrip Nilai Siswa')
@section('header', 'Transkrip & Laporan Nilai')
@section('subheader', 'Daftar seluruh nilai mata pelajaran yang telah diinput oleh guru')

@section('content')
<!-- Print-Only Official School Letterhead -->
<div class="print-only mb-6 pb-4 border-b-4 border-double border-slate-900">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-slate-600">Yayasan Prawitama</p>
            <h1 class="text-2xl font-extrabold text-slate-900 uppercase">SMK Wikrama Bogor</h1>
            <p class="text-xs text-slate-700">Jl. Raya Wangun Kel. Sindangsari, Bogor Timur 16146 &bull; Website: smkwikrama.sch.id</p>
        </div>
        <div class="text-right">
            <span class="inline-block px-3 py-1 border border-slate-800 text-xs font-bold uppercase">Transkrip Nilai Siswa</span>
            <p class="text-xs text-slate-600 mt-1">Tahun Ajaran 2026/2027</p>
        </div>
    </div>
</div>

<!-- Action Bar (Hidden when printing) -->
<div class="no-print flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
    <div>
        <h2 class="font-bold text-wikrama-navy text-base">Laporan Hasil Belajar Siswa</h2>
        <p class="text-xs text-slate-500">Klik tombol Cetak Laporan Nilai untuk mencetak atau menyimpan sebagai PDF melalui dialog print browser.</p>
    </div>
    <button type="button"
            onclick="window.print()"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-wikrama-navy hover:bg-wikrama-navy-light text-white text-sm font-bold shadow-sm transition">
        <svg class="w-4 h-4 text-wikrama-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
        </svg>
        <span>Cetak Laporan Nilai</span>
    </button>
</div>

<!-- Student Identity Box (Visible both on screen and print) -->
<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm print-reset">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
        <div>
            <span class="text-xs font-bold uppercase text-slate-400 block">NIS / Nama Lengkap</span>
            <span class="font-bold text-wikrama-navy">{{ $siswa->nis }} — {{ $siswa->nama_lengkap }}</span>
        </div>
        <div>
            <span class="text-xs font-bold uppercase text-slate-400 block">Program Keahlian</span>
            <span class="font-semibold text-slate-800">{{ $siswa->jurusan->kode_jurusan }} ({{ $siswa->jurusan->nama_jurusan }})</span>
        </div>
        <div>
            <span class="text-xs font-bold uppercase text-slate-400 block">Rombongan Belajar</span>
            <span class="font-bold text-slate-800">{{ $siswa->rombel }}</span>
        </div>
        <div>
            <span class="text-xs font-bold uppercase text-slate-400 block">Rayon & Pembimbing</span>
            <span class="font-semibold text-slate-800">{{ $siswa->rayon->nama_rayon }} ({{ $siswa->rayon->pembimbing_rayon }})</span>
        </div>
    </div>
</div>

<!-- Summary Strip -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase">Mapel Dinilai</p>
        <p class="text-2xl font-extrabold text-wikrama-navy mt-1">{{ $summary['total_mapel'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase">Rata-rata Akhir</p>
        <p class="text-2xl font-extrabold text-wikrama-navy mt-1">{{ number_format($summary['rata_rata'], 2) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase">Tuntas</p>
        <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $summary['tuntas'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase">Remedial</p>
        <p class="text-2xl font-extrabold text-red-600 mt-1">{{ $summary['remedial'] }}</p>
    </div>
</div>

<!-- Grades Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden print-reset">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-wikrama-navy text-white uppercase text-xs font-bold">
                <tr>
                    <th class="px-5 py-3.5 w-12">No</th>
                    <th class="px-5 py-3.5">Kode</th>
                    <th class="px-5 py-3.5">Mata Pelajaran</th>
                    <th class="px-4 py-3.5 text-center">KKM</th>
                    <th class="px-4 py-3.5 text-center">Tugas</th>
                    <th class="px-4 py-3.5 text-center">UTS</th>
                    <th class="px-4 py-3.5 text-center">UAS</th>
                    <th class="px-4 py-3.5 text-center">Nilai Akhir</th>
                    <th class="px-5 py-3.5 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($nilais as $index => $nilai)
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-5 py-3.5 text-slate-500">{{ $index + 1 }}</td>
                        <td class="px-5 py-3.5 font-mono text-xs font-bold text-wikrama-navy">{{ $nilai->mapel->kode_mapel }}</td>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-slate-800">{{ $nilai->mapel->nama_mapel }}</div>
                            <div class="text-xs text-slate-400">Pengajar: {{ $nilai->guru->name }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-center font-semibold text-slate-600">{{ $nilai->mapel->kkm }}</td>
                        <td class="px-4 py-3.5 text-center">{{ number_format($nilai->nilai_tugas, 1) }}</td>
                        <td class="px-4 py-3.5 text-center">{{ number_format($nilai->nilai_uts, 1) }}</td>
                        <td class="px-4 py-3.5 text-center">{{ number_format($nilai->nilai_uas, 1) }}</td>
                        <td class="px-4 py-3.5 text-center font-extrabold text-wikrama-navy">{{ number_format($nilai->nilai_akhir, 2) }}</td>
                        <td class="px-5 py-3.5 text-center">
                            @if($nilai->keterangan === 'Tuntas')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                    Tuntas
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                    Remedial
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-10 text-center text-slate-500">
                            Belum ada nilai mata pelajaran yang diinput oleh guru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Print-Only Signature Block -->
<div class="print-only pt-10">
    <div class="grid grid-cols-2 gap-12 text-sm text-center">
        <div>
            <p>Mengetahui,</p>
            <p class="font-bold">Orang Tua / Wali Siswa</p>
            <div class="h-20"></div>
            <p class="font-semibold underline">__________________________</p>
        </div>
        <div>
            <p>Bogor, {{ now()->translatedFormat('d F Y') }}</p>
            <p class="font-bold">Pembimbing Rayon {{ $siswa->rayon->nama_rayon }}</p>
            <div class="h-20"></div>
            <p class="font-bold underline">{{ $siswa->rayon->pembimbing_rayon }}</p>
        </div>
    </div>
</div>
@endsection
