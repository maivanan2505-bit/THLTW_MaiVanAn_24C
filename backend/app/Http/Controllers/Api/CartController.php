<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartItemRequest;
use App\Http\Requests\CartCouponRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\Member;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index(Request $request): CartResource|JsonResponse
    {
        $cart = $request->user()->cart()->with('items.product.images')->first();

        return $cart
            ? new CartResource($cart)
            : response()->json(['data' => $this->emptyCart()]);
    }

    public function store(CartItemRequest $request): JsonResponse
    {
        $cart = DB::transaction(function () use ($request): Cart {
            $member = Member::query()
                ->whereKey($request->user()->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $product = Product::query()
                ->where('is_active', true)
                ->lockForUpdate()
                ->findOrFail($request->integer('product_id'));
            $cart = $member->cart()->firstOrCreate();
            $item = $cart->items()->where('product_id', $product->id)->lockForUpdate()->first();
            $quantity = ($item?->quantity ?? 0) + $request->integer('quantity');

            abort_if(
                $quantity > $product->stock,
                422,
                'So luong vuot qua ton kho hien tai.'
            );

            $cart->items()->updateOrCreate(
                ['product_id' => $product->id],
                ['quantity' => $quantity],
            );

            return $cart;
        });

        return (new CartResource($cart->load('items.product.images')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(CartItemRequest $request, int $itemId): CartResource
    {
        $cart = DB::transaction(function () use ($request, $itemId): Cart {
            $cart = $this->lockedCart($request);
            abort_if(! $cart, 404, 'Gio hang trong.');
            $item = $cart->items()->with('product')->lockForUpdate()->findOrFail($itemId);

            abort_if(! $item->product->is_active, 404, 'San pham khong con duoc ban.');
            abort_if(
                $request->integer('quantity') > $item->product->stock,
                422,
                'So luong vuot qua ton kho hien tai.'
            );

            $item->update(['quantity' => $request->integer('quantity')]);

            return $cart;
        });

        return new CartResource($cart->load('items.product.images'));
    }

    public function destroyItem(Request $request, int $itemId): CartResource
    {
        $cart = DB::transaction(function () use ($request, $itemId): Cart {
            $cart = $this->lockedCart($request);
            abort_if(! $cart, 404, 'Gio hang trong.');
            $cart->items()->findOrFail($itemId)->delete();

            return $cart;
        });

        return new CartResource($cart->load('items.product.images'));
    }

    public function destroy(Request $request): JsonResponse
    {
        $cart = DB::transaction(function () use ($request): ?Cart {
            $cart = $this->lockedCart($request);
            $cart?->items()->delete();

            return $cart;
        });

        return response()->json([
            'data' => $cart
                ? (new CartResource($cart->load('items.product.images')))->resolve()
                : $this->emptyCart(),
            'message' => 'Da xoa gio hang.',
        ]);
    }

    public function applyCoupon(CartCouponRequest $request): JsonResponse
    {
        $cart = $request->user()->cart()->first();
        abort_if(! $cart, 422, 'Gio hang dang trong.');

        $itemIds = $request->validated('item_ids');
        $items = $cart->items()
            ->with('product')
            ->whereIn('id', $itemIds)
            ->get();
        abort_if($items->count() !== count(array_unique($itemIds)), 404, 'Dong gio hang khong ton tai.');
        abort_if(
            $items->contains(fn ($item) => ! $item->product->is_active || $item->quantity > $item->product->stock),
            422,
            'Gio hang co san pham khong du dieu kien mua.'
        );

        $promotion = Promotion::query()
            ->whereRaw('LOWER(code) = ?', [Str::lower(trim($request->validated('code')))])
            ->first();
        abort_if(! $promotion, 422, 'Ma giam gia khong ton tai.');

        $now = now();
        abort_if(! $promotion->is_active, 422, 'Ma giam gia da ngung ap dung.');
        abort_if($promotion->starts_at && $now->lt($promotion->starts_at), 422, 'Ma giam gia chua den thoi gian ap dung.');
        abort_if($promotion->ends_at && $now->gt($promotion->ends_at), 422, 'Ma giam gia da het han.');
        abort_if(
            $promotion->usage_limit !== null && $promotion->usage_count >= $promotion->usage_limit,
            422,
            'Ma giam gia da het luot su dung.'
        );

        $subtotal = (float) $items->sum(
            fn ($item) => $item->product->finalPrice() * $item->quantity
        );
        abort_if(
            $subtotal < (float) $promotion->minimum_order_amount,
            422,
            'Gia tri san pham chua dat muc toi thieu de dung ma.'
        );

        $discount = $promotion->discount_type === 'percent'
            ? $subtotal * (float) $promotion->discount_value / 100
            : (float) $promotion->discount_value;
        if ($promotion->maximum_discount_amount !== null) {
            $discount = min($discount, (float) $promotion->maximum_discount_amount);
        }
        $discount = round(min($discount, $subtotal), 2);

        return response()->json([
            'data' => [
                'id' => $promotion->id,
                'code' => $promotion->code,
                'name' => $promotion->name,
                'subtotal' => round($subtotal, 2),
                'discount_amount' => $discount,
                'total_after_discount' => round($subtotal - $discount, 2),
            ],
            'message' => 'Ap dung ma giam gia thanh cong.',
        ]);
    }

    private function lockedCart(Request $request): ?Cart
    {
        $member = Member::query()
            ->whereKey($request->user()->getKey())
            ->lockForUpdate()
            ->firstOrFail();

        return $member->cart()->lockForUpdate()->first();
    }

    private function emptyCart(): array
    {
        return ['id' => null, 'items' => [], 'total_quantity' => 0, 'total_amount' => 0];
    }
}
