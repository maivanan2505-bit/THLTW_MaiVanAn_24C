<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('carts')) {
            Schema::create('carts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('session_id')->nullable()->index();
                $table->string('status', 30)->default('active')->index();
                $table->timestamps();
            });
        }

        $cartItemsAlreadyExisted = Schema::hasTable('cart_items');

        if (! $cartItemsAlreadyExisted) {
            Schema::create('cart_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cart_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->constrained()->restrictOnDelete();
                $table->unsignedInteger('quantity')->default(1);
                $table->timestamps();
                $table->unique(['cart_id', 'product_id']);
            });
        } else {
            $foreignKeys = Schema::getForeignKeys('cart_items');
            $hasCartForeignKey = collect($foreignKeys)->contains(fn (array $key) => $key['columns'] === ['cart_id']);
            $hasProductForeignKey = collect($foreignKeys)->contains(fn (array $key) => $key['columns'] === ['product_id']);

            if (! $hasCartForeignKey) {
                Schema::table('cart_items', function (Blueprint $table) {
                    $table->foreign('cart_id')->references('id')->on('carts')->cascadeOnDelete();
                });
            }

            if (! $hasProductForeignKey) {
                Schema::table('cart_items', function (Blueprint $table) {
                    $table->foreign('product_id')->references('id')->on('products')->restrictOnDelete();
                });
            }

            if (! Schema::hasIndex('cart_items', ['cart_id', 'product_id'], 'unique')) {
                Schema::table('cart_items', function (Blueprint $table) {
                    $table->unique(['cart_id', 'product_id']);
                });
            }
        }

        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('discount_type', 20); // percent or fixed
            $table->decimal('discount_value', 12, 2);
            $table->decimal('minimum_order_amount', 12, 2)->default(0);
            $table->decimal('maximum_discount_amount', 12, 2)->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('usage_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('promotion_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotion_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unique(['promotion_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotion_products');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
    }
};
