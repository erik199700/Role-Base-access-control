<?php

namespace App\Http\Requests\Admin\Permission;

use App\Http\Requests\IndonesianFormRequest;
use App\Models\Permission;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class UpdatePermissionRequest extends IndonesianFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $permission = $this->route('permission');

        return $permission instanceof Permission
            && ($this->user()?->can('update', $permission) ?? false);
    }

    protected function prepareForValidation(): void
    {
        // Slug permission selalu mengikuti nama agar keduanya tidak menyimpang setelah diedit.
        $name = $this->input('nama');

        $this->merge([
            'slug' => filled($name) ? Str::slug($name) : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Ambil Permission yang sedang diedit.
        $permission = $this->route('permission');

        $permissionId = $permission->getKey();

        return [
            'nama' => ['required', 'string', 'max:100', Rule::unique('permissions', 'nama')->ignore($permissionId)],
            'modul' => ['required', 'string', 'max:100'],
            'slug' => [
                'required_with:nama',
                'string',
                'max:150',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('permissions', 'slug')->ignore($permissionId),
            ],
        ];
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'slug.required_with' => 'Slug tidak dapat dibuat dari nama permission.',
        ]);
    }
}
