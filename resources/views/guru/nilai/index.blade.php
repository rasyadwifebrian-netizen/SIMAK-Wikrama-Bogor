@extends('layouts.app')

@section('title', 'Input & Edit Nilai')
@section('header', 'Input & Edit Nilai Siswa')
@section('subheader', 'Pilih mata pelajaran dan rombel untuk mengisi nilai Tugas, UTS, dan UAS')

@section('content')
<!-- Filter Selection Card -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
    <form action="{{ route('guru.nilai.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <div class="md:col-span-5">
            <label for="mapel_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Mata Pelajaran</label>
            <select id="mapel_id"
                    name="mapel_id"
                    required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none">
                <option value="">-- Pilih Mata Pelajaran --</option>
                @foreach($mapels as $mapel)
                    <option value="{{ $mapel->id }}" @selected((string) $selectedMapelId === (string) $mapel->id)>
                        {{ $mapel->kode_mapel }} — {{ $mapel->nama_mapel }} (KKM: {{ $mapel->kkm }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-5">
            <label for="rombel" class="block text-sm font-semibold text-slate-700 mb-1.5">Rombongan Belajar (Rombel)</label>
            <select id="rombel"
                    name="rombel"
                    required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none">
                <option value="">-- Pilih Rombel --</option>
                @foreach($rombels as $rombelItem)
                    <option value="{{ $rombelItem }}" @selected($selectedRombel === $rombelItem)>
                        {{ $rombelItem }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <button type="submit"
                    class="w-full px-5 py-2.5 rounded-xl bg-wikrama-navy hover:bg-wikrama-navy-light text-white text-sm font-bold shadow-sm transition">
                Tampilkan
            </button>
        </div>
    </form>
</div>

@if($selectedMapel && $selectedRombel)
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-wikrama-navy text-white flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-bold text-base">{{ $selectedMapel->nama_mapel }} ({{ $selectedMapel->kode_mapel }})</h3>
                <p class="text-xs text-slate-200">Rombel: <strong>{{ $selectedRombel }}</strong> &bull; Standar KKM: <strong class="text-wikrama-gold">{{ $selectedMapel->kkm }}</strong></p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/10 text-xs font-semibold">
                Rumus: (Tugas + UTS + UAS) / 3
            </span>
        </div>

        @if($siswas->isEmpty())
            <div class="p-8 text-center text-sm text-slate-500">
                Belum ada siswa terdaftar pada rombel <strong>{{ $selectedRombel }}</strong>.
            </div>
        @else
            <form action="{{ route('guru.nilai.batch') }}" method="POST">
                @csrf
                <input type="hidden" name="mapel_id" value="{{ $selectedMapel->id }}">
                <input type="hidden" name="rombel" value="{{ $selectedRombel }}">

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3.5 w-12">No</th>
                                <th class="px-5 py-3.5">NIS</th>
                                <th class="px-5 py-3.5">Nama Siswa</th>
                                <th class="px-4 py-3.5 w-32 text-center">Nilai Tugas</th>
                                <th class="px-4 py-3.5 w-32 text-center">Nilai UTS</th>
                                <th class="px-4 py-3.5 w-32 text-center">Nilai UAS</th>
                                <th class="px-4 py-3.5 w-28 text-center">Nilai Akhir</th>
                                <th class="px-4 py-3.5 w-36 text-center">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($siswas as $idx => $siswa)
                                @php
                                    $nilai = $existingNilais->get($siswa->id);
                                    $tugasVal = old("nilai.{$idx}.nilai_tugas", $nilai ? (float) $nilai->nilai_tugas : '');
                                    $utsVal = old("nilai.{$idx}.nilai_uts", $nilai ? (float) $nilai->nilai_uts : '');
                                    $uasVal = old("nilai.{$idx}.nilai_uas", $nilai ? (float) $nilai->nilai_uas : '');
                                @endphp
                                <tr class="hover:bg-slate-50/70 grade-row" data-kkm="{{ $selectedMapel->kkm }}">
                                    <td class="px-5 py-3.5 text-slate-500">{{ $idx + 1 }}</td>
                                    <td class="px-5 py-3.5 font-mono font-semibold text-wikrama-navy">{{ $siswa->nis }}</td>
                                    <td class="px-5 py-3.5">
                                        <div class="font-semibold text-slate-800">{{ $siswa->nama_lengkap }}</div>
                                        <div class="text-xs text-slate-500">{{ $siswa->rayon->nama_rayon }}</div>
                                        <input type="hidden" name="nilai[{{ $idx }}][siswa_id]" value="{{ $siswa->id }}">
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               max="100"
                                               name="nilai[{{ $idx }}][nilai_tugas]"
                                               value="{{ $tugasVal }}"
                                               placeholder="0-100"
                                               class="grade-input grade-tugas w-full px-3 py-2 rounded-lg border border-slate-300 text-center text-sm focus:border-wikrama-navy outline-none">
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               max="100"
                                               name="nilai[{{ $idx }}][nilai_uts]"
                                               value="{{ $utsVal }}"
                                               placeholder="0-100"
                                               class="grade-input grade-uts w-full px-3 py-2 rounded-lg border border-slate-300 text-center text-sm focus:border-wikrama-navy outline-none">
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               max="100"
                                               name="nilai[{{ $idx }}][nilai_uas]"
                                               value="{{ $uasVal }}"
                                               placeholder="0-100"
                                               class="grade-input grade-uas w-full px-3 py-2 rounded-lg border border-slate-300 text-center text-sm focus:border-wikrama-navy outline-none">
                                    </td>
                                    <td class="px-4 py-3 text-center font-extrabold text-wikrama-navy grade-akhir">
                                        {{ $nilai ? number_format($nilai->nilai_akhir, 2) : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-center grade-status">
                                        @if($nilai)
                                            @if($nilai->keterangan === 'Tuntas')
                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Tuntas</span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Belum Tuntas</span>
                                            @endif
                                        @else
                                            <span class="text-xs text-slate-400">Belum diisi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-xs text-slate-500">
                        Baris yang dikosongkan seluruhnya tidak akan disimpan. Nilai akhir dan ketuntasan dihitung otomatis saat disimpan.
                    </p>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-wikrama-gold hover:bg-amber-400 text-wikrama-navy-dark text-sm font-extrabold shadow-sm transition">
                        Simpan Semua Nilai
                    </button>
                </div>
            </form>
        @endif
    </div>
@else
    <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center">
        <p class="font-bold text-wikrama-navy text-base">Pilih Mata Pelajaran dan Rombel Terlebih Dahulu</p>
        <p class="text-sm text-slate-500 mt-1">Gunakan filter di atas untuk memunculkan daftar siswa beserta kolom input nilai Tugas, UTS, dan UAS.</p>
    </div>
@endif
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.grade-row').forEach(function (row) {
        const kkm = parseFloat(row.dataset.kkm || '75');
        const tugasEl = row.querySelector('.grade-tugas');
        const utsEl = row.querySelector('.grade-uts');
        const uasEl = row.querySelector('.grade-uas');
        const akhirEl = row.querySelector('.grade-akhir');
        const statusEl = row.querySelector('.grade-status');

        function recalculate() {
            const hasAny = tugasEl.value !== '' || utsEl.value !== '' || uasEl.value !== '';
            if (!hasAny) {
                akhirEl.textContent = '-';
                statusEl.innerHTML = '<span class="text-xs text-slate-400">Belum diisi</span>';
                return;
            }
            const t = parseFloat(tugasEl.value || '0');
            const m = parseFloat(utsEl.value || '0');
            const u = parseFloat(uasEl.value || '0');
            const avg = ((t + m + u) / 3).toFixed(2);
            akhirEl.textContent = avg;

            if (parseFloat(avg) >= kkm) {
                statusEl.innerHTML = '<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Tuntas</span>';
            } else {
                statusEl.innerHTML = '<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Belum Tuntas</span>';
            }
        }

        [tugasEl, utsEl, uasEl].forEach(el => el.addEventListener('input', recalculate));
    });
</script>
@endpush
