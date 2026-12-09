<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JurusanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $jurusanId = $this->route('jurusan')?->id;

        return [
            'kode_jurusan' => [
                'required',
                'string',
                'max:20',
                Rule::unique('jurusans', 'kode_jurusan')->ignore($jurusanId),
            ],
            'nama_jurusan' => ['required', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_jurusan.required' => 'Kode jurusan wajib diisi.',
            'kode_jurusan.unique' => 'Kode jurusan sudah terdaftar.',
            'kode_jurusan.max' => 'Kode jurusan maksimal 20 karakter.',
            'nama_jurusan.required' => 'Nama jurusan wajib diisi.',
        ];
    }
}
