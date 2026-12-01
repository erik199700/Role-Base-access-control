<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait hasSearch 
{
    abstract protected function getSearchableColumns(): array;

    public function scopeSearch(Builder $query, string $search): void
    {
      $query->where(function (Builder $query) use ($search): void {
          foreach ($this->getSearchableColumns() as $column) {
              $query->orWhere($column, 'like', $search.'%');
          }
      });
    }
    
}
