<?php

namespace App\Http\Requests\Admin\Role;

use App\Http\Requests\IndonesianFormRequest;
use App\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleCreateRequest extends IndonesianFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Role::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        // Slug yang diisi admin menjadi sumber utama; jika kosong, bentuk dari nama role.
        $source = $this->filled('slug') ? $this->input('slug') : $this->input('nama');
        $slug = filled($source) ? Str::slug($source) : null;

        $this->merge([
            'slug' => $slug,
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
            'nama' => ['required', 'string', 'max:100', Rule::unique('roles', 'nama')],
            'slug' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('roles', 'slug'),
            ],
        ];
    }
}
