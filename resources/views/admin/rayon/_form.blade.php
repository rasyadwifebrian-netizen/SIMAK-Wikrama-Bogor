<div class="space-y-5">
    <div>
        <label for="nama_rayon" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Rayon <span class="text-red-500">*</span></label>
        <input type="text"
               id="nama_rayon"
               name="nama_rayon"
               value="{{ old('nama_rayon', $rayon->nama_rayon ?? '') }}"
               required
               placeholder="Contoh: Cicurug 1, Tajur 2, Wikrama 3"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
    </div>

    <div>
        <label for="pembimbing_rayon" class="block text-sm font-semibold text-slate-700 mb-1.5">Pembimbing Rayon <span class="text-red-500">*</span></label>
        <input type="text"
               id="pembimbing_rayon"
               name="pembimbing_rayon"
               value="{{ old('pembimbing_rayon', $rayon->pembimbing_rayon ?? '') }}"
               required
               placeholder="Contoh: Deden Maulana, S.Pd."
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
    </div>
</div>
