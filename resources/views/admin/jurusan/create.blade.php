@extends('layouts.app')

@section('title', 'Tambah Jurusan')
@section('header', 'Tambah Data Jurusan')
@section('subheader', 'Tambahkan program keahlian baru di SMK Wikrama Bogor')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form action="{{ route('admin.jurusan.store') }}" method="POST" class="space-y-6">
        @csrf
        @include('admin.jurusan._form')

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
            <a href="{{ route('admin.jurusan.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold transition">
                Batal
            </a>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-wikrama-navy hover:bg-wikrama-navy-light text-white text-sm font-bold shadow-sm transition">
                Simpan Jurusan
            </button>
        </div>
    </form>
</div>
@endsection
