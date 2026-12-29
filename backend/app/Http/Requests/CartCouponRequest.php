<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartCouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:80'],
            'item_ids' => ['required', 'array', 'min:1'],
            'item_ids.*' => ['required', 'integer', 'min:1', 'distinct'],
        ];
    }
}
