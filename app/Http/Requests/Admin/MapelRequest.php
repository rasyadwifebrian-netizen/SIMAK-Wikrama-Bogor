<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MapelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $mapelId = $this->route('mapel')?->id;

        return [
            'kode_mapel' => [
                'required',
                'string',
                'max:30',
                Rule::unique('mapels', 'kode_mapel')->ignore($mapelId),
            ],
            'nama_mapel' => ['required', 'string', 'max:150'],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'kkm.required' => 'Nilai KKM wajib diisi.',
            'kkm.integer' => 'Nilai KKM harus berupa angka bulat.',
            'kkm.min' => 'Nilai KKM minimal 0.',
            'kkm.max' => 'Nilai KKM maksimal 100.',
        ];
    }
}
