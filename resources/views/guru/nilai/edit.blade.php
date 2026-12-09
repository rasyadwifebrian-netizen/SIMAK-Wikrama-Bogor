@extends('layouts.app')

@section('title', 'Edit Nilai Siswa')
@section('header', 'Edit Nilai Siswa')
@section('subheader', 'Perbarui komponen nilai Tugas, UTS, dan UAS')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
        <div>
            <span class="text-xs text-slate-400 uppercase font-bold block">Siswa</span>
            <span class="font-bold text-wikrama-navy">{{ $nilai->siswa->nama_lengkap }}</span>
            <span class="text-xs text-slate-500 block">NIS: {{ $nilai->siswa->nis }} &bull; {{ $nilai->siswa->rombel }}</span>
        </div>
        <div>
            <span class="text-xs text-slate-400 uppercase font-bold block">Mata Pelajaran</span>
            <span class="font-bold text-wikrama-navy">{{ $nilai->mapel->nama_mapel }}</span>
            <span class="text-xs text-slate-500 block">KKM: {{ $nilai->mapel->kkm }}</span>
        </div>
    </div>

    <form action="{{ route('guru.nilai.update', $nilai) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="nilai_tugas" class="block text-sm font-semibold text-slate-700 mb-1.5">Nilai Tugas</label>
                <input type="number" step="0.01" min="0" max="100" id="nilai_tugas" name="nilai_tugas"
                       value="{{ old('nilai_tugas', $nilai->nilai_tugas) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-wikrama-navy outline-none">
            </div>
            <div>
                <label for="nilai_uts" class="block text-sm font-semibold text-slate-700 mb-1.5">Nilai UTS</label>
                <input type="number" step="0.01" min="0" max="100" id="nilai_uts" name="nilai_uts"
                       value="{{ old('nilai_uts', $nilai->nilai_uts) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-wikrama-navy outline-none">
            </div>
            <div>
                <label for="nilai_uas" class="block text-sm font-semibold text-slate-700 mb-1.5">Nilai UAS</label>
                <input type="number" step="0.01" min="0" max="100" id="nilai_uas" name="nilai_uas"
                       value="{{ old('nilai_uas', $nilai->nilai_uas) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-wikrama-navy outline-none">
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
            <a href="{{ route('guru.nilai.rekap', ['mapel_id' => $nilai->mapel_id]) }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold transition">
                Batal
            </a>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-wikrama-navy hover:bg-wikrama-navy-light text-white text-sm font-bold shadow-sm transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
