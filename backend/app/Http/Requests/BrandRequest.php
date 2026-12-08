<?php

namespace App\Http\Requests;

use App\Models\Brand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $brand = $this->route('brand');
        $brandId = $brand instanceof Brand ? $brand->id : $brand;
        $updating = $brand !== null;
        $slug = Rule::unique('brands', 'slug');

        if ($brandId !== null) {
            $slug->ignore($brandId);
        }

        return [
            'name' => $updating ? ['sometimes', 'required', 'string', 'max:255'] : ['required', 'string', 'max:255'],
            'slug' => array_merge($updating ? ['sometimes', 'required'] : ['required'], ['string', 'max:255', 'alpha_dash', $slug]),
            'description' => $updating ? ['sometimes', 'nullable', 'string'] : ['nullable', 'string'],
            'logo_path' => $updating ? ['sometimes', 'nullable', 'string', 'max:255'] : ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
