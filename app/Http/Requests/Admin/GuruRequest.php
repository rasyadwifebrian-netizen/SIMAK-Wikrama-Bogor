<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuruRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $guruId = $this->route('guru')?->id;

        return [
            'name' => ['required', 'string', 'max:150'],
            'nis_nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('users', 'nis_nip')->ignore($guruId),
            ],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($guruId),
            ],
            'password' => [
                $guruId ? 'nullable' : 'required',
                'string',
                'min:6',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap guru wajib diisi.',
            'nis_nip.required' => 'NIP guru wajib diisi.',
            'nis_nip.unique' => 'NIP tersebut sudah terdaftar.',
            'email.required' => 'Email guru wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi untuk akun guru baru.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ];
    }
}
