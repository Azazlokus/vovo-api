<?php

declare(strict_types=1);

namespace App\QueryFilters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\QueryBuilder\Filters\Filter;

/** @implements Filter<Model> */
class InStockFilter implements Filter
{
    public function __invoke(Builder $query, mixed $value, string $property): void
    {
        $boolValue = filter_var($value, FILTER_VALIDATE_BOOLEAN);
        $query->where('in_stock', $boolValue);
    }
}
