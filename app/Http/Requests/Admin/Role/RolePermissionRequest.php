<?php

namespace App\Http\Requests\Admin\Role;

use App\Http\Requests\IndonesianFormRequest;
use Illuminate\Validation\Rule;

class RolePermissionRequest extends IndonesianFormRequest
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
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'distinct', Rule::exists('permissions', 'id')],
        ];
    }
}
