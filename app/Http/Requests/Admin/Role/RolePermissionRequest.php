<?php

namespace App\Http\Requests\Admin\Role;

use App\Http\Requests\IndonesianFormRequest;
use App\Models\Role;
use Illuminate\Validation\Rule;

class RolePermissionRequest extends IndonesianFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $role = $this->route('role');

        return $role instanceof Role
            && ($this->user()?->can('updatePermissions', $role) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Tidak mengirim checkbox berarti menghapus seluruh permission dari role.
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'distinct', Rule::exists('permissions', 'id')],
        ];
    }
}
