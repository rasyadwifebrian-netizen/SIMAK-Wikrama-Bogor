@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('header', 'Profil & Ringkasan Akademik Siswa')
@section('subheader', 'Informasi identitas akademik, rayon, dan jadwal pelajaran Anda')

@section('content')
<!-- Student Identity Banner -->
<div class="rounded-2xl bg-gradient-to-r from-wikrama-navy-dark via-wikrama-navy to-wikrama-navy-light text-white p-6 sm:p-8 shadow-md">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-wikrama-gold text-wikrama-navy-dark flex items-center justify-center font-extrabold text-2xl shrink-0 shadow">
                {{ strtoupper(substr($siswa->nama_lengkap, 0, 2)) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full bg-wikrama-gold text-wikrama-navy-dark text-xs font-bold">NIS: {{ $siswa->nis }}</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-white text-xs font-semibold">{{ $siswa->rombel }}</span>
                </div>
                <h2 class="text-2xl font-extrabold">{{ $siswa->nama_lengkap }}</h2>
                <p class="text-sm text-slate-200 mt-0.5">{{ $siswa->jurusan->kode_jurusan }} — {{ $siswa->jurusan->nama_jurusan }}</p>
            </div>
        </div>

        <a href="{{ route('siswa.nilai.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-wikrama-gold hover:bg-amber-400 text-wikrama-navy-dark text-sm font-extrabold shadow transition shrink-0">
            Lihat Transkrip &amp; Cetak Nilai &rarr;
        </a>
    </div>
</div>

<!-- Profile Detail & Stats -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Biodata Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <h3 class="font-bold text-wikrama-navy border-b border-slate-100 pb-3">Biodata Akademik</h3>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between gap-3">
                <dt class="text-slate-500">NIS</dt>
                <dd class="font-mono font-bold text-wikrama-navy">{{ $siswa->nis }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-slate-500">Nama Lengkap</dt>
                <dd class="font-semibold text-slate-800 text-right">{{ $siswa->nama_lengkap }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-slate-500">Jenis Kelamin</dt>
                <dd class="font-semibold text-slate-800">{{ $siswa->jenis_kelamin_label }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-slate-500">Rombel</dt>
                <dd class="font-bold text-wikrama-navy">{{ $siswa->rombel }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-slate-500">Jurusan</dt>
                <dd class="font-semibold text-slate-800 text-right">{{ $siswa->jurusan->nama_jurusan }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-slate-500">Rayon</dt>
                <dd class="font-bold text-amber-700">{{ $siswa->rayon->nama_rayon }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-slate-500">Pembimbing Rayon</dt>
                <dd class="font-semibold text-slate-800 text-right">{{ $siswa->rayon->pembimbing_rayon }}</dd>
            </div>
        </dl>
    </div>

    <!-- Academic Stats + Schedule -->
    <div class="lg:col-span-2 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase text-slate-400">Rata-rata Nilai</p>
                <p class="text-3xl font-extrabold text-wikrama-navy mt-1">{{ number_format($rataRata, 2) }}</p>
                <p class="text-xs text-slate-500 mt-1">Dari {{ $totalMapelDinilai }} mapel dinilai</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase text-slate-400">Mapel Tuntas</p>
                <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $jumlahTuntas }}</p>
                <p class="text-xs text-slate-500 mt-1">Melampaui standar KKM</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase text-slate-400">Status Remedial</p>
                <p class="text-3xl font-extrabold text-red-600 mt-1">{{ $jumlahRemedial }}</p>
                <p class="text-xs text-slate-500 mt-1">Perlu perbaikan nilai</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-wikrama-navy">Jadwal Pelajaran Rombel {{ $siswa->rombel }}</h3>
                <span class="text-xs font-semibold text-slate-400">Semester Berjalan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3">Hari & Jam</th>
                            <th class="px-5 py-3">Mata Pelajaran</th>
                            <th class="px-5 py-3">Guru Pengampu</th>
                            <th class="px-5 py-3">Ruangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($jadwals as $jadwal)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <span class="font-bold text-wikrama-navy">{{ $jadwal->hari }}</span>
                                    <span class="block text-xs font-mono text-slate-500">
                                        {{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 font-semibold text-slate-800">{{ $jadwal->mapel->nama_mapel }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $jadwal->guru->name }}</td>
                                <td class="px-5 py-3 text-slate-500">{{ $jadwal->ruangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-6 text-center text-slate-500">Belum ada jadwal pelajaran untuk rombel {{ $siswa->rombel }}.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
