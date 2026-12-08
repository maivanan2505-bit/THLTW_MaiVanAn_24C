<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $category = $this->route('category');
        $categoryId = $category instanceof Category ? $category->id : $category;
        $updating = $category !== null;
        $slug = Rule::unique('categories', 'slug');

        if ($categoryId !== null) {
            $slug->ignore($categoryId);
        }

        $parentIdRules = $updating ? ['sometimes', 'nullable', 'integer', 'exists:categories,id'] : ['nullable', 'integer', 'exists:categories,id'];

        if ($categoryId !== null) {
            $parentIdRules[] = Rule::notIn([$categoryId]);
        }

        return [
            'name' => $updating ? ['sometimes', 'required', 'string', 'max:255'] : ['required', 'string', 'max:255'],
            'slug' => array_merge($updating ? ['sometimes', 'required'] : ['required'], ['string', 'max:255', 'alpha_dash', $slug]),
            'parent_id' => $parentIdRules,
            'description' => $updating ? ['sometimes', 'nullable', 'string'] : ['nullable', 'string'],
            'image_path' => $updating ? ['sometimes', 'nullable', 'string', 'max:255'] : ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
