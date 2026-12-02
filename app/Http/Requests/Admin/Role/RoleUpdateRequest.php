<?php

namespace App\Http\Requests\Admin\Role;

use App\Http\Requests\IndonesianFormRequest;
use App\Models\Role;
use Illuminate\Validation\Rule;

class RoleUpdateRequest extends IndonesianFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $role = $this->route('role');

        return $role instanceof Role
            && ($this->user()?->can('update', $role) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $role = $this->route('role');
        $roleId = is_object($role) ? $role->getKey() : $role;

        return [
            'nama' => ['required', 'string', 'max:100', Rule::unique('roles', 'nama')->ignore($roleId)],
        ];
    }
}
