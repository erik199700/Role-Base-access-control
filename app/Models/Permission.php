<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Concerns\HasSearch;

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
        return 'slug';
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }

//    public function scopeSearch(Builder $query, string $search): builder
//    {
//     return $query->where(function (Builder $query) use ($search): void {
//         $query->where('nama', 'like', $search.'%')
//             ->orWhere('modul', 'like', $search.'%')
//             ->orWhere('slug', 'like', $search.'%');
//     });
//    }
}

