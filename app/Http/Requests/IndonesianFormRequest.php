<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Memusatkan pesan validasi agar seluruh FormRequest memakai Bahasa Indonesia. */
abstract class IndonesianFormRequest extends FormRequest
{
    public function messages(): array
    {
        return [
            'array' => ':attribute harus berupa daftar yang valid.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'distinct' => ':attribute tidak boleh dipilih lebih dari sekali.',
            'exists' => ':attribute yang dipilih tidak tersedia.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'max' => ':attribute maksimal :max karakter.',
            'min' => ':attribute minimal :min karakter.',
            'password.max' => 'Kata sandi maksimal :max karakter.',
            'password.min' => 'Kata sandi minimal :min karakter.',
            'regex' => 'Format :attribute tidak valid.',
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'unique' => ':attribute sudah digunakan.',
            '*.email' => 'Format :attribute tidak valid.',
            'roles.*.exists' => 'Role yang dipilih tidak tersedia.',
            'permissions.*.exists' => 'Permission yang dipilih tidak tersedia.',
            'roles.*.integer' => 'Role yang dipilih tidak valid.',
            'permissions.*.integer' => 'Permission yang dipilih tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'email' => 'email',
            'password' => 'kata sandi',
            'password_confirmation' => 'konfirmasi kata sandi',
            'nama' => 'nama',
            'slug' => 'slug',
            'modul' => 'modul',
            'roles' => 'role',
            'roles.*' => 'role',
            'permissions' => 'permission',
            'permissions.*' => 'permission',
            'search' => 'pencarian',
        ];
    }
}
