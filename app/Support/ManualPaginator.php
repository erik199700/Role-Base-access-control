<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

final class ManualPaginator
{
    public static function fromQuery(Builder $query, Request $request, int $perPage, string $pageName = 'page',): LengthAwarePaginator
     {
        $currentPage = LengthAwarePaginator::resolveCurrentPage($pageName);
        // Clone query untuk menghitung total tanpa mengubah query yang akan mengambil halaman aktif.
        $total = (clone $query)->count();
        $items = $query->forPage($currentPage, $perPage)->get();

        $paginator = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'pageName' => $pageName,
            ],
        );

        $queryParameters = $request->query();
        unset($queryParameters[$pageName]);

        return $paginator->appends($queryParameters);
    }
}
