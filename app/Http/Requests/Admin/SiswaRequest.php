<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $siswa = $this->route('siswa');
        $siswaId = $siswa?->id;
        $userId = $siswa?->user_id;

        return [
            'nis' => [
                'required',
                'string',
                'max:30',
                Rule::unique('siswas', 'nis')->ignore($siswaId),
                Rule::unique('users', 'nis_nip')->ignore($userId),
            ],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'jurusan_id' => ['required', 'exists:jurusans,id'],
            'rayon_id' => ['required', 'exists:rayons,id'],
            'rombel' => ['required', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'nis.required' => 'NIS siswa wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar di sistem.',
            'nama_lengkap.required' => 'Nama lengkap siswa wajib diisi.',
            'email.required' => 'Email siswa wajib diisi untuk akun login.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'jurusan_id.required' => 'Jurusan wajib dipilih.',
            'jurusan_id.exists' => 'Jurusan yang dipilih tidak valid.',
            'rayon_id.required' => 'Rayon wajib dipilih.',
            'rayon_id.exists' => 'Rayon yang dipilih tidak valid.',
            'rombel.required' => 'Rombel wajib diisi (contoh: PPLG XI-1).',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ];
    }
}
