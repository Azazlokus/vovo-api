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
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request): JsonResponse
    {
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

        $data = ApiNanoPaginator::paginate(
            $query,
            ProductResource::class,
            $request->integer('page', 1),
            $request->integer('per_page', 15),
            $request
        );

        return Api::success('Products retrieved successfully', $data);
    }
}
