<div class="space-y-5">
    <div>
        <label for="kode_jurusan" class="block text-sm font-semibold text-slate-700 mb-1.5">Kode Jurusan <span class="text-red-500">*</span></label>
        <input type="text"
               id="kode_jurusan"
               name="kode_jurusan"
               value="{{ old('kode_jurusan', $jurusan->kode_jurusan ?? '') }}"
               required
               placeholder="Contoh: PPLG, TJKT, DKV"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm uppercase">
    </div>

    <div>
        <label for="nama_jurusan" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Jurusan <span class="text-red-500">*</span></label>
        <input type="text"
               id="nama_jurusan"
               name="nama_jurusan"
               value="{{ old('nama_jurusan', $jurusan->nama_jurusan ?? '') }}"
               required
               placeholder="Contoh: Pengembangan Perangkat Lunak dan Gim"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
    </div>
</div>
