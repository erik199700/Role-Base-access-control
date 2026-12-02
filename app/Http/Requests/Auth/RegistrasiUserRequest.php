<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\IndonesianFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RegistrasiUserRequest extends IndonesianFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Simpan email dalam bentuk kanonis agar akun duplikat beda kapitalisasi tidak lolos.
        $this->merge([
            'email' => Str::lower(trim((string) $this->input('email'))),
        ]);

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['string', 'required', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'string', 'min:11', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(12)->max(64)],
        ];
    }
}
