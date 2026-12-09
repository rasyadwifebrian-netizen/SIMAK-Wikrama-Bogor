<div class="space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="nis" class="block text-sm font-semibold text-slate-700 mb-1.5">NIS <span class="text-red-500">*</span></label>
            <input type="text"
                   id="nis"
                   name="nis"
                   value="{{ old('nis', $siswa->nis ?? '') }}"
                   required
                   placeholder="Contoh: 12209013"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
        </div>

        <div>
            <label for="jenis_kelamin" class="block text-sm font-semibold text-slate-700 mb-1.5">Jenis Kelamin <span class="text-red-500">*</span></label>
            <select id="jenis_kelamin"
                    name="jenis_kelamin"
                    required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm bg-white">
                <option value="">Pilih Jenis Kelamin</option>
                <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'L')>Laki-laki (L)</option>
                <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'P')>Perempuan (P)</option>
            </select>
        </div>
    </div>

    <div>
        <label for="nama_lengkap" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
        <input type="text"
               id="nama_lengkap"
               name="nama_lengkap"
               value="{{ old('nama_lengkap', $siswa->nama_lengkap ?? '') }}"
               required
               placeholder="Masukkan nama lengkap siswa"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="jurusan_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Jurusan Keahlian <span class="text-red-500">*</span></label>
            <select id="jurusan_id"
                    name="jurusan_id"
                    required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm bg-white">
                <option value="">Pilih Jurusan</option>
                @foreach($jurusans as $jurusan)
                    <option value="{{ $jurusan->id }}" @selected((string) old('jurusan_id', $siswa->jurusan_id ?? '') === (string) $jurusan->id)>
                        {{ $jurusan->kode_jurusan }} — {{ $jurusan->nama_jurusan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="rayon_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Rayon <span class="text-red-500">*</span></label>
            <select id="rayon_id"
                    name="rayon_id"
                    required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm bg-white">
                <option value="">Pilih Rayon</option>
                @foreach($rayons as $rayon)
                    <option value="{{ $rayon->id }}" @selected((string) old('rayon_id', $siswa->rayon_id ?? '') === (string) $rayon->id)>
                        {{ $rayon->nama_rayon }} ({{ $rayon->pembimbing_rayon }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="rombel" class="block text-sm font-semibold text-slate-700 mb-1.5">Rombel <span class="text-red-500">*</span></label>
            <input type="text"
                   id="rombel"
                   name="rombel"
                   value="{{ old('rombel', $siswa->rombel ?? '') }}"
                   required
                   placeholder="Contoh: PPLG XI-1"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm uppercase">
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Akun Siswa <span class="text-red-500">*</span></label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email', $siswa->user->email ?? '') }}"
                   required
                   placeholder="nama@smkwikrama.sch.id"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm">
        </div>
    </div>

    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Kata Sandi Akun Login
            <span class="text-xs font-normal text-slate-500">
                @if(isset($siswa))
                    (Kosongkan jika tidak ingin mengubah password)
                @else
                    (Opsional — jika dikosongkan otomatis menjadi <code class="font-bold text-wikrama-navy">password</code>)
                @endif
            </span>
        </label>
        <input type="password"
               id="password"
               name="password"
               placeholder="Minimal 6 karakter"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm bg-white">
    </div>
</div>
