<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\Member;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
