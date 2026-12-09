@extends('layouts.app')

@section('title', 'Dashboard Guru')
@section('header', 'Dashboard Guru Pengajar')
@section('subheader', 'Ringkasan mata pelajaran, status penilaian, dan jadwal mengajar')

@section('content')
<!-- Hero Banner -->
<div class="rounded-2xl bg-gradient-to-r from-wikrama-navy-dark via-wikrama-navy to-wikrama-navy-light text-white p-6 sm:p-8 shadow-md">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-wikrama-gold text-wikrama-navy-dark text-xs font-bold mb-2">
                NIP: {{ $guru->nis_nip ?? '-' }}
            </span>
            <h2 class="text-2xl font-extrabold">Selamat Mengajar, {{ $guru->name }}</h2>
            <p class="text-sm text-slate-200 mt-1">
                Kelola penilaian Tugas, UTS, dan UAS siswa secara cepat dengan kalkulasi otomatis nilai akhir dan KKM.
            </p>
        </div>
        <div class="flex flex-wrap gap-2.5 shrink-0">
            <a href="{{ route('guru.nilai.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-wikrama-gold hover:bg-amber-400 text-wikrama-navy-dark text-sm font-bold shadow transition">
                + Input Nilai Siswa
            </a>
            <a href="{{ route('guru.nilai.rekap') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-sm font-semibold border border-white/20 transition">
                Lihat Rekapitulasi
            </a>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Mata Pelajaran</p>
        <p class="text-3xl font-extrabold text-wikrama-navy mt-1">{{ $mapels->count() }}</p>
        <p class="text-xs text-slate-500 mt-1">Aktif di kurikulum SMK Wikrama</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Siswa Sudah Dinilai</p>
        <p class="text-3xl font-extrabold text-wikrama-navy mt-1">{{ $totalSiswaDinilai }} <span class="text-base font-semibold text-slate-400">/ {{ $totalSiswa }}</span></p>
        <p class="text-xs text-slate-500 mt-1">{{ $totalNilaiDiinputGuru }} total entri nilai Anda</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Nilai Tuntas</p>
        <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $totalTuntas }}</p>
        <p class="text-xs text-slate-500 mt-1">Memenuhi standar KKM</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Belum Tuntas (Remedial)</p>
        <p class="text-3xl font-extrabold text-red-600 mt-1">{{ $totalRemedial }}</p>
        <p class="text-xs text-slate-500 mt-1">Perlu tindak lanjut / remedial</p>
    </div>
</div>

<!-- Ringkasan Mapel & Jadwal -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="font-bold text-wikrama-navy">Ringkasan Mata Pelajaran & Ketuntasan</h3>
            <a href="{{ route('guru.nilai.index') }}" class="text-xs font-semibold text-amber-600 hover:underline">Input Nilai &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Mata Pelajaran</th>
                        <th class="px-6 py-3.5 text-center">KKM</th>
                        <th class="px-6 py-3.5 text-center">Dinilai</th>
                        <th class="px-6 py-3.5 text-center">Tuntas</th>
                        <th class="px-6 py-3.5 text-center">Remedial</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($mapels as $mapel)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-6 py-3.5">
                                <div class="font-semibold text-slate-800">{{ $mapel->nama_mapel }}</div>
                                <div class="text-xs font-mono text-slate-400">{{ $mapel->kode_mapel }}</div>
                            </td>
                            <td class="px-6 py-3.5 text-center font-bold text-wikrama-navy">{{ $mapel->kkm }}</td>
                            <td class="px-6 py-3.5 text-center">{{ $mapel->nilais_count }}</td>
                            <td class="px-6 py-3.5 text-center">
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">{{ $mapel->nilais_tuntas_count }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-center">
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">{{ $mapel->nilais_remedial_count }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('guru.nilai.index', ['mapel_id' => $mapel->id]) }}"
                                   class="text-xs font-bold text-wikrama-navy hover:text-amber-600">
                                    Input &rarr;
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="font-bold text-wikrama-navy">Jadwal Mengajar Anda</h3>
            <a href="{{ route('guru.jadwal.index') }}" class="text-xs font-semibold text-amber-600 hover:underline">Detail</a>
        </div>
        <div class="p-5 space-y-3">
            @forelse($jadwals as $jadwal)
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="flex items-center justify-between mb-1">
                        <span class="px-2.5 py-0.5 rounded-md bg-wikrama-navy text-wikrama-gold text-xs font-bold">{{ $jadwal->hari }}</span>
                        <span class="text-xs font-mono text-slate-500">{{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}</span>
                    </div>
                    <p class="font-bold text-sm text-slate-800">{{ $jadwal->mapel->nama_mapel }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $jadwal->rombel }} &bull; {{ $jadwal->ruangan ?? 'Ruang Kelas' }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada jadwal mengajar yang ditugaskan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
