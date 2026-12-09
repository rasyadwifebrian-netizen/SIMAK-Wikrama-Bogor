<div class="space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="mapel_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Mata Pelajaran <span class="text-red-500">*</span></label>
            <select id="mapel_id" name="mapel_id" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-wikrama-navy outline-none">
                <option value="">Pilih Mapel</option>
                @foreach($mapels as $mapel)
                    <option value="{{ $mapel->id }}" @selected((string) old('mapel_id', $jadwal->mapel_id ?? '') === (string) $mapel->id)>
                        {{ $mapel->kode_mapel }} — {{ $mapel->nama_mapel }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="guru_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Guru Pengampu <span class="text-red-500">*</span></label>
            <select id="guru_id" name="guru_id" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-wikrama-navy outline-none">
                <option value="">Pilih Guru</option>
                @foreach($gurus as $guru)
                    <option value="{{ $guru->id }}" @selected((string) old('guru_id', $jadwal->guru_id ?? '') === (string) $guru->id)>
                        {{ $guru->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="jurusan_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Jurusan <span class="text-red-500">*</span></label>
            <select id="jurusan_id" name="jurusan_id" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-wikrama-navy outline-none">
                <option value="">Pilih Jurusan</option>
                @foreach($jurusans as $jurusan)
                    <option value="{{ $jurusan->id }}" @selected((string) old('jurusan_id', $jadwal->jurusan_id ?? '') === (string) $jurusan->id)>
                        {{ $jurusan->kode_jurusan }} — {{ $jurusan->nama_jurusan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="rombel" class="block text-sm font-semibold text-slate-700 mb-1.5">Rombel <span class="text-red-500">*</span></label>
            <input type="text"
                   id="rombel"
                   name="rombel"
                   value="{{ old('rombel', $jadwal->rombel ?? '') }}"
                   required
                   placeholder="Contoh: PPLG XI-1"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm uppercase focus:border-wikrama-navy outline-none">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div>
            <label for="hari" class="block text-sm font-semibold text-slate-700 mb-1.5">Hari <span class="text-red-500">*</span></label>
            <select id="hari" name="hari" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-wikrama-navy outline-none">
                <option value="">Pilih Hari</option>
                @foreach($hariList as $item)
                    <option value="{{ $item }}" @selected(old('hari', $jadwal->hari ?? '') === $item)>{{ $item }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="jam_mulai" class="block text-sm font-semibold text-slate-700 mb-1.5">Jam Mulai <span class="text-red-500">*</span></label>
            <input type="time"
                   id="jam_mulai"
                   name="jam_mulai"
                   value="{{ old('jam_mulai', isset($jadwal) ? substr($jadwal->jam_mulai, 0, 5) : '07:00') }}"
                   required
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-wikrama-navy outline-none">
        </div>

        <div>
            <label for="jam_selesai" class="block text-sm font-semibold text-slate-700 mb-1.5">Jam Selesai <span class="text-red-500">*</span></label>
            <input type="time"
                   id="jam_selesai"
                   name="jam_selesai"
                   value="{{ old('jam_selesai', isset($jadwal) ? substr($jadwal->jam_selesai, 0, 5) : '09:00') }}"
                   required
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-wikrama-navy outline-none">
        </div>
    </div>

    <div>
        <label for="ruangan" class="block text-sm font-semibold text-slate-700 mb-1.5">Ruangan / Lab</label>
        <input type="text"
               id="ruangan"
               name="ruangan"
               value="{{ old('ruangan', $jadwal->ruangan ?? '') }}"
               placeholder="Contoh: Lab PPLG 1 / Ruang 204"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-wikrama-navy outline-none">
    </div>
</div>
