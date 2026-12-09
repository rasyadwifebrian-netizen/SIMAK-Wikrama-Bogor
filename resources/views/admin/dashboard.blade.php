@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Administrator')
@section('subheader', 'Ringkasan statistik akademik SMK Wikrama Bogor')

@section('content')
<!-- Welcome Banner -->
<div class="rounded-2xl bg-gradient-to-r from-wikrama-navy-dark via-wikrama-navy to-wikrama-navy-light text-white p-6 sm:p-8 shadow-md relative overflow-hidden">
    <div class="absolute right-0 top-0 h-full w-64 bg-wikrama-gold/10 rounded-l-full blur-2xl"></div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-wikrama-gold text-wikrama-navy-dark text-xs font-bold mb-3">
                Panel Kendali Akademik
            </span>
            <h2 class="text-2xl font-extrabold">Selamat Datang, {{ auth()->user()->name }}</h2>
            <p class="text-sm text-slate-200 mt-1 max-w-2xl">
                Pantau seluruh data siswa, guru, program keahlian, pembinaan rayon, jadwal pelajaran, dan statistik ketuntasan belajar di SMK Wikrama Bogor.
            </p>
        </div>
        <div class="flex flex-wrap gap-2.5 shrink-0">
            <a href="{{ route('admin.siswa.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-wikrama-gold hover:bg-amber-400 text-wikrama-navy-dark text-sm font-bold shadow transition">
                + Tambah Siswa
            </a>
            <a href="{{ route('admin.guru.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-sm font-semibold border border-white/20 transition">
                + Tambah Guru
            </a>
        </div>
    </div>
</div>

<!-- 4 Main Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Siswa</p>
            <p class="text-3xl font-extrabold text-wikrama-navy mt-1">{{ $stats['total_siswa'] }}</p>
            <a href="{{ route('admin.siswa.index') }}" class="text-xs font-semibold text-amber-600 hover:underline mt-2 inline-block">Kelola siswa &rarr;</a>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-wikrama-navy flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Guru</p>
            <p class="text-3xl font-extrabold text-wikrama-navy mt-1">{{ $stats['total_guru'] }}</p>
            <a href="{{ route('admin.guru.index') }}" class="text-xs font-semibold text-amber-600 hover:underline mt-2 inline-block">Kelola guru &rarr;</a>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Jurusan</p>
            <p class="text-3xl font-extrabold text-wikrama-navy mt-1">{{ $stats['total_jurusan'] }}</p>
            <a href="{{ route('admin.jurusan.index') }}" class="text-xs font-semibold text-amber-600 hover:underline mt-2 inline-block">Kelola jurusan &rarr;</a>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Rayon</p>
            <p class="text-3xl font-extrabold text-wikrama-navy mt-1">{{ $stats['total_rayon'] }}</p>
            <a href="{{ route('admin.rayon.index') }}" class="text-xs font-semibold text-amber-600 hover:underline mt-2 inline-block">Kelola rayon &rarr;</a>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
    </div>
</div>

<!-- Secondary Academic Overview -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Mata Pelajaran</span>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-wikrama-navy">{{ $stats['total_mapel'] }} Mapel</span>
        </div>
        <p class="text-sm text-slate-600 mt-2">Tercatat {{ $stats['total_jadwal'] }} sesi jadwal pelajaran aktif.</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Nilai Tuntas</span>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">{{ $stats['nilai_tuntas'] }} Data</span>
        </div>
        <p class="text-sm text-slate-600 mt-2">Memenuhi atau melampaui KKM mata pelajaran.</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Perlu Remedial</span>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">{{ $stats['nilai_remedial'] }} Data</span>
        </div>
        <p class="text-sm text-slate-600 mt-2">Nilai akhir di bawah batas KKM yang ditentukan.</p>
    </div>
</div>

<!-- Distributions & Recent Students -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Sebaran Jurusan -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="font-bold text-wikrama-navy">Sebaran Siswa per Jurusan</h3>
            <a href="{{ route('admin.jurusan.index') }}" class="text-xs font-semibold text-amber-600 hover:underline">Lihat semua</a>
        </div>
        <div class="p-6 space-y-4">
            @forelse($jurusanDistribution as $jurusan)
                @php
                    $percent = $stats['total_siswa'] > 0 ? round(($jurusan->siswas_count / $stats['total_siswa']) * 100) : 0;
                @endphp
                <div>
                    <div class="flex items-center justify-between text-sm mb-1.5">
                        <span class="font-semibold text-slate-700">
                            <span class="inline-block px-2 py-0.5 rounded bg-wikrama-navy text-wikrama-gold text-xs font-bold mr-1.5">{{ $jurusan->kode_jurusan }}</span>
                            {{ $jurusan->nama_jurusan }}
                        </span>
                        <span class="font-bold text-wikrama-navy">{{ $jurusan->siswas_count }} siswa</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-wikrama-navy rounded-full" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada data jurusan.</p>
            @endforelse
        </div>
    </div>

    <!-- Sebaran Rayon -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="font-bold text-wikrama-navy">Sebaran Siswa per Rayon</h3>
            <a href="{{ route('admin.rayon.index') }}" class="text-xs font-semibold text-amber-600 hover:underline">Lihat semua</a>
        </div>
        <div class="p-6 space-y-3">
            @forelse($rayonDistribution as $rayon)
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <div>
                        <p class="font-bold text-sm text-wikrama-navy">{{ $rayon->nama_rayon }}</p>
                        <p class="text-xs text-slate-500">Pembimbing: {{ $rayon->pembimbing_rayon }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-wikrama-gold-soft text-amber-800">
                        {{ $rayon->siswas_count }} Siswa
                    </span>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada data rayon.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Recent Students Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h3 class="font-bold text-wikrama-navy">Siswa Terbaru Terdaftar</h3>
        <a href="{{ route('admin.siswa.index') }}" class="text-xs font-semibold text-amber-600 hover:underline">Kelola Data Siswa &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3.5">NIS</th>
                    <th class="px-6 py-3.5">Nama Lengkap</th>
                    <th class="px-6 py-3.5">Rombel</th>
                    <th class="px-6 py-3.5">Jurusan</th>
                    <th class="px-6 py-3.5">Rayon</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentSiswas as $siswa)
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-6 py-3.5 font-mono font-semibold text-wikrama-navy">{{ $siswa->nis }}</td>
                        <td class="px-6 py-3.5 font-semibold text-slate-800">{{ $siswa->nama_lengkap }}</td>
                        <td class="px-6 py-3.5">{{ $siswa->rombel }}</td>
                        <td class="px-6 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-wikrama-navy">{{ $siswa->jurusan->kode_jurusan }}</span>
                        </td>
                        <td class="px-6 py-3.5 text-slate-600">{{ $siswa->rayon->nama_rayon }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-slate-500">Belum ada data siswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
