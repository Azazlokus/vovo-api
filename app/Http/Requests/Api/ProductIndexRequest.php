<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use App\Support\Api;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ConditionalRules;
use Illuminate\Validation\Rule;

class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, ConditionalRules|string>> */
    public function rules(): array
    {
        return [
            'filter' => ['sometimes', 'array'],
            'filter.q' => ['sometimes', 'string', 'max:255'],
            'filter.price_from' => ['sometimes', 'numeric', 'min:0'],
            'filter.price_to' => ['sometimes', 'numeric', 'min:0', 'nullable', Rule::when($this->has('filter.price_from'), 'gte:filter.price_from')],
            'filter.category_id' => ['sometimes', 'integer', 'min:1'],
            'filter.in_stock' => ['sometimes', 'in:true,false,0,1'],
            'filter.rating_from' => ['sometimes', 'numeric', 'min:0', 'max:5'],
            'sort' => ['sometimes', 'in:price_asc,price_desc,rating_desc,newest'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:500'],
        ];
    }

    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            Api::unprocessableEntity('Validation failed', $validator->errors()->toArray())
        );
    }
}
