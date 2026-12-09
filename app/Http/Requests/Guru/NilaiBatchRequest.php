<?php

namespace App\Http\Requests\Guru;

use Illuminate\Foundation\Http\FormRequest;

class NilaiBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isGuru() ?? false;
    }

    public function rules(): array
    {
        return [
            'mapel_id' => ['required', 'exists:mapels,id'],
            'rombel' => ['required', 'string', 'max:50'],
            'nilai' => ['required', 'array', 'min:1'],
            'nilai.*.siswa_id' => ['required', 'exists:siswas,id'],
            'nilai.*.nilai_tugas' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai.*.nilai_uts' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai.*.nilai_uas' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'mapel_id.required' => 'Mata pelajaran wajib dipilih.',
            'rombel.required' => 'Rombel wajib dipilih.',
            'nilai.required' => 'Data nilai siswa tidak boleh kosong.',
            'nilai.*.nilai_tugas.numeric' => 'Nilai tugas harus berupa angka.',
            'nilai.*.nilai_tugas.min' => 'Nilai tugas minimal 0.',
            'nilai.*.nilai_tugas.max' => 'Nilai tugas maksimal 100.',
            'nilai.*.nilai_uts.numeric' => 'Nilai UTS harus berupa angka.',
            'nilai.*.nilai_uts.min' => 'Nilai UTS minimal 0.',
            'nilai.*.nilai_uts.max' => 'Nilai UTS maksimal 100.',
            'nilai.*.nilai_uas.numeric' => 'Nilai UAS harus berupa angka.',
            'nilai.*.nilai_uas.min' => 'Nilai UAS minimal 0.',
            'nilai.*.nilai_uas.max' => 'Nilai UAS maksimal 100.',
        ];
    }
}
