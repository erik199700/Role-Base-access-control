<?php

namespace App\Http\Requests\Admin\Permission;

use App\Http\Requests\IndonesianFormRequest;
use App\Models\Permission;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CreatePermissionRequest extends IndonesianFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Permission::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        // Prioritaskan slug manual jika tersedia.
        // Jika kosong, gunakan nama sebagai sumber slug.
        $source = $this->filled('slug') ? $this->input('slug') : $this->input('nama');

        $this->merge([
            'slug' => filled($source) ? Str::slug($source) : null,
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
            'nama' => ['required', 'string', 'max:100', Rule::unique('permissions', 'nama')],
            'modul' => ['required', 'string', 'max:100'],
            'slug' => [
                'required',
                'string',
                'max:150',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('permissions', 'slug'),
            ],
        ];
    }
}
