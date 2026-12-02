<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Concerns\HasSearch;
use App\Policies\Admin\Permission\PermissionPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

#[UsePolicy(PermissionPolicy::class)]
class Permission extends Model
{
    use HasSearch;

    protected function getSearchableColumns(): array
    {
        return ['nama', 'slug', 'modul'];
    }

    protected $fillable = [
        'nama',
        'slug',
        'modul',
    ];

    public function getRouteKeyName(): string
    {
        // Slug menjadi identifier permission pada URL dan route model binding.
        return 'slug';
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }
}

