<?php

namespace App\Http\Resources;

use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'items' => $this->items->map(function (CartItem $item): array {
                $product = $item->product;
                $image = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                $price = $product->finalPrice();

                return [
                    'id' => $item->id,
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'slug' => $product->slug,
                    'thumbnail_url' => $image ? Storage::disk('public')->url($image->path) : null,
                    'price' => $price,
                    'quantity' => $item->quantity,
                    'stock' => $product->stock,
                    'available' => $product->is_active && $item->quantity <= $product->stock,
                    'subtotal' => round($price * $item->quantity, 2),
                ];
            })->values(),
            'total_quantity' => $this->totalQuantity(),
            'total_amount' => $this->totalAmount(),
        ];
    }
}
