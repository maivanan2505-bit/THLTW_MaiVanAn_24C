<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $product = $this->route('product');
        $productId = $product instanceof Product ? $product->id : $product;
        $updating = $product !== null;
        $slug = Rule::unique('products', 'slug');
        $sku = Rule::unique('products', 'sku');

        if ($productId !== null) {
            $slug->ignore($productId);
            $sku->ignore($productId);
        }

        return [
            'category_id' => $updating ? ['sometimes', 'required', 'integer', 'exists:categories,id'] : ['required', 'integer', 'exists:categories,id'],
            'brand_id' => $updating ? ['sometimes', 'nullable', 'integer', 'exists:brands,id'] : ['nullable', 'integer', 'exists:brands,id'],
            'name' => $updating ? ['sometimes', 'required', 'string', 'max:255'] : ['required', 'string', 'max:255'],
            'slug' => array_merge($updating ? ['sometimes', 'required'] : ['required'], ['string', 'max:255', 'alpha_dash', $slug]),
            'sku' => array_merge($updating ? ['sometimes', 'required'] : ['required'], ['string', 'max:255', $sku]),
            'description' => $updating ? ['sometimes', 'nullable', 'string'] : ['nullable', 'string'],
            'price' => $updating ? ['sometimes', 'required', 'numeric', 'gt:0', 'decimal:0,2'] : ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'sale_price' => ['sometimes', 'nullable', 'numeric', 'gt:0', 'decimal:0,2'],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'unit' => $updating ? ['sometimes', 'required', 'string', 'max:30'] : ['sometimes', 'required', 'string', 'max:30'],
            'origin' => $updating ? ['sometimes', 'nullable', 'string', 'max:120'] : ['nullable', 'string', 'max:120'],
            'is_active' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $product = $this->route('product');
            $storedPrice = $product instanceof Product ? $product->price : null;
            $storedSalePrice = $product instanceof Product ? $product->sale_price : null;
            $price = $this->input('price', $storedPrice);
            $salePrice = $this->input('sale_price', $storedSalePrice);

            if ($price !== null && $salePrice !== null && is_numeric($price) && is_numeric($salePrice) && (float) $salePrice > (float) $price) {
                $validator->errors()->add('sale_price', 'Giá khuyến mãi phải nhỏ hơn hoặc bằng giá gốc.');
            }
        });
    }
}
