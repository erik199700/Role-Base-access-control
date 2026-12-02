<?php

namespace App\Http\Requests\Admin\User;

use App\Http\Requests\IndonesianFormRequest;
use App\Models\User;
use App\Support\UserAccountRules;

class UserCreateRequest extends IndonesianFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', User::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => UserAccountRules::normalizeEmail($this->input('email')),
        ]);
    }

    public function rules(): array
    {
        return UserAccountRules::creation();
    }
}
