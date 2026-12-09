<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap & Gelar <span class="text-red-500">*</span></label>
        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $guru->name ?? '') }}"
               required
               placeholder="Contoh: Arif Rahman, S.Kom."
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="nis_nip" class="block text-sm font-semibold text-slate-700 mb-1.5">NIP <span class="text-red-500">*</span></label>
            <input type="text"
                   id="nis_nip"
                   name="nis_nip"
                   value="{{ old('nis_nip', $guru->nis_nip ?? '') }}"
                   required
                   placeholder="Contoh: 198904122015031001"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
        </div>
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Login <span class="text-red-500">*</span></label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email', $guru->email ?? '') }}"
                   required
                   placeholder="nama@smkwikrama.sch.id"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
        </div>
    </div>

    <div>
        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Kata Sandi
            @if(isset($guru))
                <span class="text-xs font-normal text-slate-400">(Kosongkan jika tidak ingin mengubah password)</span>
            @else
                <span class="text-red-500">*</span>
            @endif
        </label>
        <input type="password"
               id="password"
               name="password"
               {{ isset($guru) ? '' : 'required' }}
               placeholder="Minimal 6 karakter"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
    </div>
</div>
