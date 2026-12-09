@extends('layouts.app')

@section('title', 'Edit Guru')
@section('header', 'Edit Data Guru')
@section('subheader', 'Perbarui profil dan kredensial akun guru')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form action="{{ route('admin.guru.update', $guru) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin.guru._form', ['guru' => $guru])

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
            <a href="{{ route('admin.guru.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold transition">
                Batal
            </a>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-wikrama-navy hover:bg-wikrama-navy-light text-white text-sm font-bold shadow-sm transition">
                Perbarui Data Guru
            </button>
        </div>
    </form>
</div>
@endsection
