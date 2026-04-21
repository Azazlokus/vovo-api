<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Fluent;
use Spatie\QueryBuilder\QueryBuilder;
use Webmozart\Assert\Assert;

class ApiNanoPaginator
{
    private const DEFAULT_PER_PAGE = 15;

    private const DEFAULT_PAGE = 1;

    private const MAX_PER_PAGE = 500;

    /**
     * @param  Builder<Model>|QueryBuilder<Model>  $queryBuilder
     * @param  class-string<JsonResource>  $resourceClass
     * @return array<string, mixed>
     */
    public static function paginate(
        Builder|QueryBuilder $queryBuilder,
        string $resourceClass,
        ?int $page,
        ?int $perPage,
        ?Request $request = null
    ): array {
        $request ??= request();

        Assert::subclassOf($resourceClass, JsonResource::class, 'NanoPaginator supports only JsonResource classes');

        $parameters = new Fluent(validator(
            [
                'page' => $page ?? self::DEFAULT_PAGE,
                'per_page' => $perPage ?? self::DEFAULT_PER_PAGE,
            ],
            [
                'page' => ['integer', 'min:1'],
                'per_page' => ['integer', 'min:0', 'max:'.self::MAX_PER_PAGE],
            ]
        )->validate());

        $result = $queryBuilder->paginate(
            $parameters->get('per_page'),
            ['*'],
            'page',
            $parameters->get('page')
        );

        return [
            'pagination' => [
                'page' => $parameters->get('page'),
                'per_page' => $result->perPage(),
                'total' => $result->total(),
                'last_page' => $result->lastPage(),
            ],
            'items' => $resourceClass::collection($result->items())->toArray($request),
        ];
    }
}
