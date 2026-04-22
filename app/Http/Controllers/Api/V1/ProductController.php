<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ProductIndexRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\QueryFilters\InStockFilter;
use App\QueryFilters\NameFilter;
use App\QueryFilters\PriceFromFilter;
use App\QueryFilters\PriceToFilter;
use App\QueryFilters\RatingFromFilter;
use App\QuerySorts\ColumnSort;
use App\Support\Api;
use App\Support\ApiNanoPaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use OpenApi\Attributes as OA;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class ProductController extends Controller
{
    #[OA\Get(
        path: '/api/v1/products',
        summary: 'Список товаров с фильтрацией и сортировкой',
        tags: ['Товары'],
        parameters: [
            new OA\Parameter(name: 'filter[q]', in: 'query', description: 'Fulltext-поиск по названию', schema: new OA\Schema(type: 'string', example: 'телефон')),
            new OA\Parameter(name: 'filter[price_from]', in: 'query', description: 'Цена от', schema: new OA\Schema(type: 'number', example: 100)),
            new OA\Parameter(name: 'filter[price_to]', in: 'query', description: 'Цена до', schema: new OA\Schema(type: 'number', example: 5000)),
            new OA\Parameter(name: 'filter[category_id]', in: 'query', description: 'ID категории', schema: new OA\Schema(type: 'integer', example: 1)),
            new OA\Parameter(name: 'filter[in_stock]', in: 'query', description: 'Только в наличии', schema: new OA\Schema(type: 'string', enum: ['true', 'false'], example: 'true')),
            new OA\Parameter(name: 'filter[rating_from]', in: 'query', description: 'Рейтинг от (0–5)', schema: new OA\Schema(type: 'number', minimum: 0, maximum: 5, example: 4.0)),
            new OA\Parameter(name: 'sort', in: 'query', description: 'Сортировка', schema: new OA\Schema(type: 'string', enum: ['price_asc', 'price_desc', 'rating_desc', 'newest'], example: 'price_asc')),
            new OA\Parameter(name: 'page', in: 'query', description: 'Номер страницы', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
            new OA\Parameter(name: 'per_page', in: 'query', description: 'Элементов на странице (макс. 500)', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 500, example: 15)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'message', type: 'string', example: 'Products retrieved successfully'),
                    new OA\Property(
                        property: 'data',
                        type: 'object',
                        properties: [
                            new OA\Property(
                                property: 'pagination',
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'page', type: 'integer', example: 1),
                                    new OA\Property(property: 'per_page', type: 'integer', example: 15),
                                    new OA\Property(property: 'total', type: 'integer', example: 50),
                                    new OA\Property(property: 'last_page', type: 'integer', example: 4),
                                ]
                            ),
                            new OA\Property(
                                property: 'items',
                                type: 'array',
                                items: new OA\Items(ref: '#/components/schemas/Product')
                            ),
                        ]
                    ),
                ])
            ),
            new OA\Response(
                response: 422,
                description: 'Ошибка валидации',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'message', type: 'string', example: 'Validation failed'),
                    new OA\Property(property: 'errors', type: 'object'),
                ])
            ),
        ]
    )]
    public function index(ProductIndexRequest $request): JsonResponse
    {
        $params = $request->query();
        ksort($params);
        $cacheKey = 'products.'.md5(serialize($params));
        $cacheHit = Cache::tags(['products'])->has($cacheKey);

        $data = Cache::tags(['products'])->remember($cacheKey, 300, function () use ($request) {
            $query = QueryBuilder::for(Product::class)
                ->with('category')
                ->allowedFilters(
                    AllowedFilter::custom('q', new NameFilter),
                    AllowedFilter::custom('price_from', new PriceFromFilter),
                    AllowedFilter::custom('price_to', new PriceToFilter),
                    AllowedFilter::exact('category_id'),
                    AllowedFilter::custom('in_stock', new InStockFilter),
                    AllowedFilter::custom('rating_from', new RatingFromFilter),
                )
                ->allowedSorts(
                    AllowedSort::custom('price_asc', new ColumnSort('price', 'asc'), 'price_asc'),
                    AllowedSort::custom('price_desc', new ColumnSort('price', 'desc'), 'price_desc'),
                    AllowedSort::custom('rating_desc', new ColumnSort('rating', 'desc'), 'rating_desc'),
                    AllowedSort::custom('newest', new ColumnSort('created_at', 'desc'), 'newest'),
                )
                ->defaultSort('-created_at');

            return ApiNanoPaginator::paginate(
                $query,
                ProductResource::class,
                $request->integer('page', 1),
                $request->integer('per_page', 15),
                $request
            );
        });

        return Api::success('Products retrieved successfully', $data)
            ->header('X-Cache', $cacheHit ? 'HIT' : 'MISS');
    }
}
