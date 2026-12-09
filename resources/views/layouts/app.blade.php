<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMAK') — SMK Wikrama Bogor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        wikrama: {
                            navy: '#0F2557',
                            'navy-dark': '#0A193B',
                            'navy-light': '#1B3B82',
                            gold: '#F59E0B',
                            'gold-dark': '#D97706',
                            'gold-soft': '#FEF3C7',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .print-only { display: none; }
        @media print {
            body { background: #ffffff !important; color: #000000 !important; }
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            .print-reset {
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            @page { size: A4 portrait; margin: 1.4cm; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">
@php
    $user = auth()->user();
    $roleLabel = match ($user->role) {
        'admin' => 'Administrator',
        'guru' => 'Guru Pengajar',
        default => 'Siswa',
    };
@endphp

<div class="min-h-screen flex">
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-30 hidden lg:hidden no-print"
         onclick="toggleSidebar(false)"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
           class="no-print fixed inset-y-0 left-0 z-40 w-72 bg-wikrama-navy-dark text-white transform -translate-x-full lg:translate-x-0 lg:static lg:inset-0 transition-transform duration-200 ease-in-out flex flex-col shadow-xl">
        <!-- Brand Header -->
        <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between">
            <a href="{{ route($user->dashboardRoute()) }}" class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-wikrama-gold flex items-center justify-center text-wikrama-navy-dark font-extrabold text-lg shadow-md shadow-amber-500/20">
                    W
                </div>
                <div>
                    <div class="text-base font-extrabold tracking-wide text-white leading-tight">SIMAK WIKRAMA</div>
                    <div class="text-[11px] font-medium text-amber-300/90 tracking-wider uppercase">SMK Wikrama Bogor</div>
                </div>
            </a>
            <button type="button" onclick="toggleSidebar(false)" class="lg:hidden text-slate-300 hover:text-white p-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- User Role Card -->
        <div class="px-5 py-4 border-b border-white/10 bg-white/5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-wikrama-navy-light border border-wikrama-gold/40 flex items-center justify-center font-bold text-amber-300 text-sm shrink-0">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ $user->name }}</p>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-wikrama-gold text-wikrama-navy-dark">
                            {{ $roleLabel }}
                        </span>
                        @if($user->nis_nip)
                            <span class="text-[11px] text-slate-300 truncate">{{ $user->nis_nip }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto text-sm">
            @if($user->isAdmin())
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Menu Utama</p>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard Admin</span>
                </a>

                <p class="px-3 pt-4 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Master Akademik</p>
                <a href="{{ route('admin.jurusan.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.jurusan.*') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Data Jurusan</span>
                </a>
                <a href="{{ route('admin.rayon.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.rayon.*') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Data Rayon</span>
                </a>
                <a href="{{ route('admin.mapel.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.mapel.*') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span>Mata Pelajaran</span>
                </a>
                <a href="{{ route('admin.jadwal.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.jadwal.*') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Jadwal Pelajaran</span>
                </a>

                <p class="px-3 pt-4 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Pengguna & Civitas</p>
                <a href="{{ route('admin.guru.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.guru.*') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Data Guru</span>
                </a>
                <a href="{{ route('admin.siswa.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.siswa.*') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>Data Siswa</span>
                </a>
            @elseif($user->isGuru())
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Portal Guru</p>
                <a href="{{ route('guru.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('guru.dashboard') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard Guru</span>
                </a>
                <a href="{{ route('guru.nilai.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('guru.nilai.index') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Input & Edit Nilai</span>
                </a>
                <a href="{{ route('guru.nilai.rekap') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('guru.nilai.rekap', 'guru.nilai.edit') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Rekapitulasi Nilai</span>
                </a>
                <a href="{{ route('guru.jadwal.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('guru.jadwal.*') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Jadwal Mengajar</span>
                </a>
            @else
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Portal Siswa</p>
                <a href="{{ route('siswa.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('siswa.dashboard') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Profil & Ringkasan</span>
                </a>
                <a href="{{ route('siswa.nilai.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('siswa.nilai.*') ? 'bg-wikrama-gold text-wikrama-navy-dark font-bold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Transkrip & Cetak Nilai</span>
                </a>
            @endif
        </nav>

        <!-- Logout Footer -->
        <div class="p-4 border-t border-white/10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-red-600/90 text-slate-100 hover:text-white text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header id="topbar" class="no-print sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200 px-4 sm:px-8 py-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                        onclick="toggleSidebar(true)"
                        class="lg:hidden p-2 rounded-lg text-wikrama-navy hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-lg sm:text-xl font-bold text-wikrama-navy truncate">@yield('header', 'Dashboard')</h1>
                    @hasSection('subheader')
                        <p class="text-xs sm:text-sm text-slate-500 truncate">@yield('subheader')</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <div class="hidden sm:flex flex-col items-end">
                    <span class="text-xs font-semibold text-wikrama-navy">Tahun Ajaran 2026/2027</span>
                    <span class="text-[11px] text-slate-500">{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
                <span class="hidden sm:inline-block h-8 w-px bg-slate-200"></span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-wikrama-gold-soft text-amber-800 border border-amber-200">
                    <span class="w-2 h-2 rounded-full bg-wikrama-gold"></span>
                    {{ $roleLabel }}
                </span>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-4 sm:p-8 print-reset">
            <div class="max-w-7xl mx-auto space-y-6 print-reset">
                <div class="no-print">
                    @include('components.flash')
                </div>

                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="no-print border-t border-slate-200 bg-white px-4 sm:px-8 py-4 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} <strong>SIMAK SMK Wikrama Bogor</strong> — Ilmu yang Amaliah, Amal yang Ilmiah, Akhlaqul Karimah.</span>
            <span>Sistem Informasi Manajemen Akademik</span>
        </footer>
    </div>
</div>

<script>
    function toggleSidebar(open) {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (open) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
    }
</script>
@stack('scripts')
</body>
</html>
