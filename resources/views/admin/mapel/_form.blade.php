<div class="space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="kode_mapel" class="block text-sm font-semibold text-slate-700 mb-1.5">Kode Mapel <span class="text-red-500">*</span></label>
            <input type="text"
                   id="kode_mapel"
                   name="kode_mapel"
                   value="{{ old('kode_mapel', $mapel->kode_mapel ?? '') }}"
                   required
                   placeholder="Contoh: PWB-01"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm uppercase">
        </div>
        <div>
            <label for="kkm" class="block text-sm font-semibold text-slate-700 mb-1.5">Nilai KKM <span class="text-red-500">*</span></label>
            <input type="number"
                   id="kkm"
                   name="kkm"
                   min="0"
                   max="100"
                   value="{{ old('kkm', $mapel->kkm ?? 75) }}"
                   required
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
        </div>
    </div>

    <div>
        <label for="nama_mapel" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Mata Pelajaran <span class="text-red-500">*</span></label>
        <input type="text"
               id="nama_mapel"
               name="nama_mapel"
               value="{{ old('nama_mapel', $mapel->nama_mapel ?? '') }}"
               required
               placeholder="Contoh: Pemrograman Web & Perangkat Bergerak"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
    </div>
</div>
