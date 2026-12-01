<?php

namespace App\Support;

use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

final class UserAccountRules
{
    public static function creation(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(12)->max(64)],
        ];
    }

    public static function normalizeEmail(mixed $email): string
    {
        return Str::lower(trim((string) $email));
    }
}
