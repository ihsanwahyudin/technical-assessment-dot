<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

/** Shared by create and update; only the unique SKU rule differs. */
final class ProductRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $sku = $this->input('sku');

        if (is_string($sku)) {
            $upperSku = Str::upper($sku);

            $this->merge(['sku' => $upperSku]);
        }
    }

    /** @return array<string, list<string|ValidationRule|Unique>> */
    public function rules(): array
    {
        return [
            'categories' => ['required', 'array'],
            'categories.*' => ['integer', 'distinct', 'exists:categories,id'],
            'sku' => [
                'required', 'string', 'max:30', 'regex:/\A[A-Z0-9-]+\z/',
                Rule::unique('products', 'sku')->ignore($this->route('product')),
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'is_active' => ['required', 'boolean'],
            'brand' => ['nullable', 'string', 'max:100'],
            'weight_grams' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'warranty_months' => ['nullable', 'integer', 'min:0', 'max:120'],
        ];
    }
}
