<?php

namespace App\Http\Requests\Admin\User;

use App\Http\Requests\IndonesianFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class UserRoleRequest extends IndonesianFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->route('user');

        return $user instanceof User
            && ($this->user()?->can('updateRoles', $user) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Daftar kosong diperbolehkan untuk mencabut semua role dari user.
            'roles' => ['nullable', 'array'],
            'roles.*' => [
                'integer',
                'distinct',
                Rule::exists('roles', 'id'),
            ],
        ];
    }
}
