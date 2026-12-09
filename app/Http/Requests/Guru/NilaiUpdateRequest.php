<?php

namespace App\Http\Requests\Guru;

use Illuminate\Foundation\Http\FormRequest;

class NilaiUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isGuru() ?? false;
    }

    public function rules(): array
    {
        return [
            'nilai_tugas' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_uts' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_uas' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'nilai_tugas.required' => 'Nilai tugas wajib diisi.',
            'nilai_tugas.numeric' => 'Nilai tugas harus berupa angka.',
            'nilai_tugas.min' => 'Nilai tugas minimal 0.',
            'nilai_tugas.max' => 'Nilai tugas maksimal 100.',
            'nilai_uts.required' => 'Nilai UTS wajib diisi.',
            'nilai_uts.numeric' => 'Nilai UTS harus berupa angka.',
            'nilai_uts.min' => 'Nilai UTS minimal 0.',
            'nilai_uts.max' => 'Nilai UTS maksimal 100.',
            'nilai_uas.required' => 'Nilai UAS wajib diisi.',
            'nilai_uas.numeric' => 'Nilai UAS harus berupa angka.',
            'nilai_uas.min' => 'Nilai UAS minimal 0.',
            'nilai_uas.max' => 'Nilai UAS maksimal 100.',
        ];
    }
}
