<?php

declare(strict_types=1);

namespace App\QueryFilters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\Filters\Filter;

/** @implements Filter<Model> */
class NameFilter implements Filter
{
    public function __invoke(Builder $query, mixed $value, string $property): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $query->where('name', 'LIKE', '%'.$value.'%');
        } else {
            $query->whereFullText('name', (string) $value);
        }
    }
}
