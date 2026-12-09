@extends('layouts.guest')

@section('title', 'Masuk Sistem')

@section('content')
<div class="min-h-screen grid lg:grid-cols-12">
    <!-- Left Hero Panel -->
    <div class="hidden lg:flex lg:col-span-7 bg-gradient-to-br from-wikrama-navy-dark via-wikrama-navy to-wikrama-navy-light text-white p-12 flex-col justify-between relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-wikrama-gold/10 blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-blue-400/10 blur-3xl"></div>

        <div class="relative z-10 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-wikrama-gold flex items-center justify-center text-wikrama-navy-dark font-extrabold text-xl shadow-lg">
                W
            </div>
            <div>
                <h2 class="text-xl font-extrabold tracking-wide">SIMAK WIKRAMA</h2>
                <p class="text-xs text-amber-300 uppercase tracking-widest font-semibold">SMK Wikrama Bogor</p>
            </div>
        </div>

        <div class="relative z-10 max-w-xl space-y-6">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-amber-300 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-wikrama-gold"></span>
                Sistem Informasi Manajemen Akademik Terpadu
            </span>
            <h1 class="text-4xl font-extrabold leading-tight">
                Kelola Data Akademik, Rayon, dan Penilaian Siswa dalam Satu Portal.
            </h1>
            <p class="text-slate-300 text-base leading-relaxed">
                Dirancang khusus mendukung manajemen kompetensi keahlian (PPLG, TJKT, DKV, PMN, MPLB, HTL, KLN), sistem pembinaan Rayon khas SMK Wikrama Bogor, serta transparansi nilai siswa secara real-time.
            </p>

            <div class="grid grid-cols-3 gap-4 pt-4">
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <div class="text-2xl font-extrabold text-wikrama-gold">7</div>
                    <div class="text-xs text-slate-200 mt-1">Program Keahlian</div>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <div class="text-2xl font-extrabold text-wikrama-gold">Rayon</div>
                    <div class="text-xs text-slate-200 mt-1">Pembinaan Karakter</div>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <div class="text-2xl font-extrabold text-wikrama-gold">3 Role</div>
                    <div class="text-xs text-slate-200 mt-1">Admin, Guru & Siswa</div>
                </div>
            </div>
        </div>

        <div class="relative z-10 text-xs text-slate-300">
            &ldquo;Ilmu yang Amaliah, Amal yang Ilmiah, Akhlaqul Karimah&rdquo; — SMK Wikrama Bogor
        </div>
    </div>

    <!-- Right Login Form Panel -->
    <div class="lg:col-span-5 flex items-center justify-center p-6 sm:p-10 bg-white">
        <div class="w-full max-w-md space-y-7">
            <div class="lg:hidden flex items-center gap-3 pb-2">
                <div class="w-10 h-10 rounded-xl bg-wikrama-navy flex items-center justify-center text-wikrama-gold font-extrabold text-lg">
                    W
                </div>
                <div>
                    <div class="font-extrabold text-wikrama-navy">SIMAK WIKRAMA</div>
                    <div class="text-xs text-slate-500">SMK Wikrama Bogor</div>
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-extrabold text-wikrama-navy">Selamat Datang Kembali</h2>
                <p class="text-sm text-slate-500 mt-1">Masuk menggunakan Email atau NIS/NIP akun Anda.</p>
            </div>

            @include('components.flash')

            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="login" class="block text-sm font-semibold text-slate-700 mb-1.5">Email atau NIS / NIP</label>
                    <input type="text"
                           id="login"
                           name="login"
                           value="{{ old('login') }}"
                           required
                           autofocus
                           placeholder="contoh: admin@smkwikrama.sch.id atau 12209001"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm transition">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="Masukkan kata sandi"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-wikrama-navy focus:ring-2 focus:ring-wikrama-navy/20 outline-none text-sm transition">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-wikrama-navy focus:ring-wikrama-navy">
                        <span>Ingat saya</span>
                    </label>
                    <span class="text-xs text-slate-400">Default demo: <code class="font-semibold text-slate-600">password</code></span>
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-wikrama-navy hover:bg-wikrama-navy-light text-white font-bold text-sm shadow-md shadow-wikrama-navy/20 transition flex items-center justify-center gap-2">
                    <span>Masuk ke SIMAK</span>
                    <svg class="w-4 h-4 text-wikrama-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </form>

            <!-- Quick Demo Login Helper -->
            <div class="pt-4 border-t border-slate-200">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Akun Demo Uji Coba (Klik untuk isi otomatis)</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <button type="button"
                            onclick="fillDemo('admin@smkwikrama.sch.id', 'password')"
                            class="text-left p-3 rounded-xl border border-slate-200 hover:border-wikrama-navy hover:bg-slate-50 transition group">
                        <div class="text-xs font-bold text-wikrama-navy group-hover:text-wikrama-navy-light">Admin</div>
                        <div class="text-[11px] text-slate-500 truncate">admin@smkwikrama.sch.id</div>
                    </button>
                    <button type="button"
                            onclick="fillDemo('guru@smkwikrama.sch.id', 'password')"
                            class="text-left p-3 rounded-xl border border-slate-200 hover:border-wikrama-navy hover:bg-slate-50 transition group">
                        <div class="text-xs font-bold text-wikrama-navy group-hover:text-wikrama-navy-light">Guru</div>
                        <div class="text-[11px] text-slate-500 truncate">guru@smkwikrama.sch.id</div>
                    </button>
                    <button type="button"
                            onclick="fillDemo('siswa@smkwikrama.sch.id', 'password')"
                            class="text-left p-3 rounded-xl border border-slate-200 hover:border-wikrama-navy hover:bg-slate-50 transition group">
                        <div class="text-xs font-bold text-wikrama-navy group-hover:text-wikrama-navy-light">Siswa</div>
                        <div class="text-[11px] text-slate-500 truncate">siswa@smkwikrama.sch.id</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function fillDemo(email, password) {
        document.getElementById('login').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection
