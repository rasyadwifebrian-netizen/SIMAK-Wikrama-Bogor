@extends('layouts.app')

@section('title', 'Jadwal Mengajar')
@section('header', 'Jadwal Mengajar Guru')
@section('subheader', 'Daftar jam mengajar mingguan Anda di SMK Wikrama Bogor')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3.5">Hari</th>
                    <th class="px-6 py-3.5">Waktu</th>
                    <th class="px-6 py-3.5">Mata Pelajaran</th>
                    <th class="px-6 py-3.5">Jurusan & Rombel</th>
                    <th class="px-6 py-3.5">Ruangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($jadwals as $jadwal)
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-lg bg-wikrama-navy text-wikrama-gold text-xs font-bold">{{ $jadwal->hari }}</span>
                        </td>
                        <td class="px-6 py-4 font-mono text-slate-700">
                            {{ substr($jadwal->jam_mulai, 0, 5) }} – {{ substr($jadwal->jam_selesai, 0, 5) }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $jadwal->mapel->nama_mapel }}</td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-wikrama-navy">{{ $jadwal->rombel }}</span>
                            <span class="text-xs text-slate-500">({{ $jadwal->jurusan->kode_jurusan }})</span>
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $jadwal->ruangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada jadwal mengajar untuk akun Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
