<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Member;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_add_duplicate_update_remove_and_clear_cart_items(): void
    {
        $member = $this->createMember('member@example.com');
        $token = $member->createToken('test')->plainTextToken;
        $product = $this->createProduct(stock: 8);

        $this->withToken($token)->getJson('/api/cart')
            ->assertOk()
            ->assertJsonPath('data.id', null)
            ->assertJsonPath('data.items', []);

        $this->withToken($token)->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertCreated()
            ->assertJsonPath('data.total_quantity', 2)
            ->assertJsonPath('data.items.0.quantity', 2)
            ->assertJsonPath('data.items.0.price', 29000);

        $response = $this->withToken($token)->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 3,
        ])->assertCreated()
            ->assertJsonPath('data.total_quantity', 5)
            ->assertJsonPath('data.items.0.quantity', 5);

        $itemId = $response->json('data.items.0.id');
        $this->assertSame(1, CartItem::query()->count());

        $this->withToken($token)->putJson('/api/cart/items/'.$itemId, ['quantity' => 4])
            ->assertOk()
            ->assertJsonPath('data.total_quantity', 4)
            ->assertJsonPath('data.items.0.subtotal', 116000);

        $this->withToken($token)->deleteJson('/api/cart/items/'.$itemId)
            ->assertOk()
            ->assertJsonPath('data.items', [])
            ->assertJsonPath('data.total_amount', 0);

        $this->withToken($token)->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertCreated();

        $this->withToken($token)->deleteJson('/api/cart')
            ->assertOk()
            ->assertJsonPath('data.items', [])
            ->assertJsonPath('data.total_quantity', 0);
    }

    public function test_cart_rejects_invalid_stock_and_other_members_cannot_change_item(): void
    {
        $member = $this->createMember('first@example.com');
        $otherMember = $this->createMember('second@example.com');
        $token = $member->createToken('first')->plainTextToken;
        $otherToken = $otherMember->createToken('second')->plainTextToken;
        $product = $this->createProduct(stock: 3);

        $this->withToken($token)->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 4,
        ])->assertUnprocessable();

        $itemId = $this->withToken($token)->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertCreated()->json('data.items.0.id');

        $this->withToken($token)->putJson('/api/cart/items/'.$itemId, ['quantity' => 4])
            ->assertUnprocessable();
        $this->withToken($otherToken)->putJson('/api/cart/items/'.$itemId, ['quantity' => 1])
            ->assertNotFound();

        $hiddenProduct = $this->createProduct(stock: 2, isActive: false);
        $this->withToken($token)->postJson('/api/cart/items', [
            'product_id' => $hiddenProduct->id,
            'quantity' => 1,
        ])->assertNotFound();
    }

    public function test_cart_requires_a_member_token(): void
    {
        $this->getJson('/api/cart')->assertUnauthorized();

        $admin = Admin::create([
            'username' => 'cart-admin',
            'full_name' => 'Admin',
            'password' => '123456',
            'role' => 'admin',
            'status' => 1,
        ]);

        $this->withToken($admin->createToken('admin')->plainTextToken)
            ->getJson('/api/cart')
            ->assertForbidden();
    }

    public function test_member_can_validate_coupon_for_selected_cart_items(): void
    {
        $member = $this->createMember('coupon@example.com');
        $token = $member->createToken('coupon')->plainTextToken;
        $product = $this->createProduct(stock: 8);
        $itemId = $this->withToken($token)->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertCreated()->json('data.items.0.id');

        Promotion::create([
            'code' => 'FRUIT10',
            'name' => 'Giam 10 phan tram',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'minimum_order_amount' => 0,
            'maximum_discount_amount' => 10000,
            'usage_limit' => 10,
            'usage_count' => 0,
            'is_active' => true,
        ]);

        $this->withToken($token)->postJson('/api/cart/coupon', [
            'code' => 'fruit10',
            'item_ids' => [$itemId],
        ])->assertOk()
            ->assertJsonPath('data.code', 'FRUIT10')
            ->assertJsonPath('data.subtotal', 58000)
            ->assertJsonPath('data.discount_amount', 5800)
            ->assertJsonPath('data.total_after_discount', 52200);

        $this->withToken($token)->postJson('/api/cart/coupon', [
            'code' => 'MISSING',
            'item_ids' => [$itemId],
        ])->assertUnprocessable();
    }

    private function createMember(string $email): Member
    {
        return Member::create([
            'full_name' => 'Thanh vien',
            'email' => $email,
            'password' => '123456',
            'status' => 1,
        ]);
    }

    private function createProduct(int $stock, bool $isActive = true): Product
    {
        $category = Category::create([
            'name' => 'Trai cay',
            'slug' => 'trai-cay-'.uniqid(),
            'is_active' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Cam tuoi',
            'slug' => 'cam-tuoi-'.uniqid(),
            'sku' => 'CAM-'.strtoupper(uniqid()),
            'price' => 35000,
            'sale_price' => 29000,
            'stock' => $stock,
            'unit' => 'kg',
            'is_active' => $isActive,
        ]);
    }
}
