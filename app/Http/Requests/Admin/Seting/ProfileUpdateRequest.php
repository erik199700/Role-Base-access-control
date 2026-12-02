<?php

namespace App\Http\Requests\Admin\Seting;

use App\Http\Requests\IndonesianFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileUpdateRequest extends IndonesianFormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->can('updateProfile', $this->user());
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => Str::lower(trim((string) $this->input('email'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->user()->getKey()),
            ],
            // Kata sandi saat ini hanya diminta jika pengguna mengisi kata sandi baru.
            'current_password' => $this->filled('password')
                ? ['required', 'current_password']
                : ['nullable'],
            'password' => ['nullable', 'confirmed', Password::min(12)->max(64)],
        ];
    }

    public function messages(): array
    {
        return [
            ...parent::messages(),
            'current_password' => 'Kata sandi saat ini tidak sesuai.',
        ];
    }

    public function attributes(): array
    {
        return [
            ...parent::attributes(),
            'current_password' => 'kata sandi saat ini',
        ];
    }
}
