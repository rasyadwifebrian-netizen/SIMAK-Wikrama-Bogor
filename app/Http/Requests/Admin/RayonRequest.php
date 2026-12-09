<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RayonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $rayonId = $this->route('rayon')?->id;

        return [
            'nama_rayon' => [
                'required',
                'string',
                'max:100',
                Rule::unique('rayons', 'nama_rayon')->ignore($rayonId),
            ],
            'pembimbing_rayon' => ['required', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_rayon.required' => 'Nama rayon wajib diisi.',
            'nama_rayon.unique' => 'Nama rayon sudah terdaftar.',
            'pembimbing_rayon.required' => 'Nama pembimbing rayon wajib diisi.',
        ];
    }
}
