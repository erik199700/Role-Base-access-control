<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\IndonesianFormRequest;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginUserRequest extends IndonesianFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:64'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => Str::lower(trim((string) $this->input('email'))),
        ]);
    }

    public function authentication(): void
    {
        // pastikan user belum dibatasi rate limiter
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey(), 60);

            throw ValidationException::withMessages([
                'email' => 'email atau password salah',
            ]);
        }
        // reset jumlah percobaan jika berhasil
        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        $key = $this->throttleKey();

        // maksimal 5 percobaan
        if (! RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        event(new Lockout($this));

        $detik = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'email' => "terlalu banyak percobaan login. silakan coba lagi dalam {$detik} detik.",
        ]);
    }

    public function throttleKey(): string
    {
        // Batasi percobaan per kombinasi email ternormalisasi dan alamat IP.
        return Str::lower(trim((string) $this->input('email'))).'|'.$this->ip();
    }
}
