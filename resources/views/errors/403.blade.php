@extends('layouts.guest')

@section('title', 'Akses Ditolak (403)')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-slate-50">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-lg border border-slate-200 p-8 text-center">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mb-5">
            <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-wikrama-navy text-wikrama-gold mb-3">HTTP 403</span>
        <h1 class="text-2xl font-extrabold text-wikrama-navy mb-2">Akses Tidak Diizinkan</h1>
        <p class="text-sm text-slate-600 mb-6">
            Maaf, peran akun Anda tidak memiliki izin untuk mengakses halaman tersebut.
        </p>
        @auth
            <a href="{{ route(auth()->user()->dashboardRoute()) }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-wikrama-navy hover:bg-wikrama-navy-light text-white text-sm font-semibold transition">
                Kembali ke Dashboard
            </a>
        @else
            <a href="{{ route('login') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-wikrama-navy hover:bg-wikrama-navy-light text-white text-sm font-semibold transition">
                Masuk ke SIMAK
            </a>
        @endauth
    </div>
</div>
@endsection
