<?php

declare(strict_types=1);

namespace App\QuerySorts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\QueryBuilder\Sorts\Sort;

class ColumnSort implements Sort
{
    public function __construct(
        private readonly string $column,
        private readonly string $direction = 'asc'
    ) {}

    /** @param Builder<Model> $query */
    public function __invoke(Builder $query, bool $descending, string $property): void
    {
        $query->orderBy($this->column, $this->direction);
    }
}
