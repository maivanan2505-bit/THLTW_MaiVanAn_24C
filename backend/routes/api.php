<?php

use App\Http\Controllers\Api\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Api\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\WorkspaceController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\MemberAuthController;
use App\Http\Controllers\Api\MemberPasswordController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

// Thành viên
Route::prefix('auth')->group(function () {
    Route::post('register', [MemberAuthController::class, 'register']);
    Route::post('login', [MemberAuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware(['auth:sanctum', 'user.type:member'])->group(function () {
        Route::post('logout', [MemberAuthController::class, 'logout']);
        Route::get('me', [MemberAuthController::class, 'me']);
        Route::patch('me', [MemberAuthController::class, 'update']);
        Route::post('password/otp', [MemberPasswordController::class, 'sendOtp'])->middleware('throttle:3,1');
        Route::put('password', [MemberPasswordController::class, 'update'])->middleware('throttle:5,1');
    });
});

// Gio hang chi danh cho thanh vien dang dang nhap
Route::middleware(['auth:sanctum', 'user.type:member'])->prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index']);
    Route::post('items', [CartController::class, 'store']);
    Route::post('coupon', [CartController::class, 'applyCoupon']);
    Route::put('items/{itemId}', [CartController::class, 'update'])->whereNumber('itemId');
    Route::delete('items/{itemId}', [CartController::class, 'destroyItem'])->whereNumber('itemId');
    Route::delete('/', [CartController::class, 'destroy']);
});

// API công khai
Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/{slug}', [CategoryController::class, 'show']);
Route::get('brands', [BrandController::class, 'index']);
Route::get('products', [ProductController::class, 'index']);

// Quản trị
Route::prefix('admin')->group(function () {
    Route::post('login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware(['auth:sanctum', 'user.type:admin'])->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout']);
        Route::get('me', [AdminAuthController::class, 'me']);
        Route::post('register', [AdminAuthController::class, 'register']);
        Route::get('dashboard', [WorkspaceController::class, 'dashboard']);
        Route::get('settings', [WorkspaceController::class, 'settings']);
        Route::put('settings', [WorkspaceController::class, 'saveSettings']);
        foreach (['users', 'orders', 'promotions', 'post-categories', 'posts', 'pages', 'menus', 'banners', 'contacts', 'stock'] as $resource) {
            Route::get($resource, [WorkspaceController::class, 'index'])->defaults('resource', $resource);
            Route::get($resource.'/{id}', [WorkspaceController::class, 'show'])->whereNumber('id')->defaults('resource', $resource);
            Route::post($resource, [WorkspaceController::class, 'store'])->defaults('resource', $resource);
            Route::put($resource.'/{id}', [WorkspaceController::class, 'update'])->whereNumber('id')->defaults('resource', $resource);
            Route::patch($resource.'/{id}', [WorkspaceController::class, 'update'])->whereNumber('id')->defaults('resource', $resource);
            Route::delete($resource.'/{id}', [WorkspaceController::class, 'destroy'])->whereNumber('id')->defaults('resource', $resource);
        }

        Route::prefix('categories')->group(function () {
            Route::get('trashed', [AdminCategoryController::class, 'trashed'])->name('admin.categories.trashed');
            Route::patch('{category}/restore', [AdminCategoryController::class, 'restore'])->whereNumber('category')->name('admin.categories.restore');
            Route::delete('{category}/force', [AdminCategoryController::class, 'forceDestroy'])->whereNumber('category')->name('admin.categories.force-destroy');
            Route::get('/', [AdminCategoryController::class, 'index']);
            Route::post('/', [AdminCategoryController::class, 'store']);
            Route::get('{category}', [AdminCategoryController::class, 'show'])->whereNumber('category');
            Route::put('{category}', [AdminCategoryController::class, 'update'])->whereNumber('category');
            Route::patch('{category}', [AdminCategoryController::class, 'update'])->whereNumber('category');
            Route::delete('{category}', [AdminCategoryController::class, 'destroy'])->whereNumber('category');
        });

        Route::prefix('brands')->group(function () {
            Route::get('trashed', [AdminBrandController::class, 'trashed'])->name('admin.brands.trashed');
            Route::patch('{brand}/restore', [AdminBrandController::class, 'restore'])->whereNumber('brand')->name('admin.brands.restore');
            Route::delete('{brand}/force', [AdminBrandController::class, 'forceDestroy'])->whereNumber('brand')->name('admin.brands.force-destroy');
            Route::get('/', [AdminBrandController::class, 'index']);
            Route::post('/', [AdminBrandController::class, 'store']);
            Route::get('{brand}', [AdminBrandController::class, 'show'])->whereNumber('brand');
            Route::put('{brand}', [AdminBrandController::class, 'update'])->whereNumber('brand');
            Route::patch('{brand}', [AdminBrandController::class, 'update'])->whereNumber('brand');
            Route::delete('{brand}', [AdminBrandController::class, 'destroy'])->whereNumber('brand');
        });

        Route::prefix('products')->group(function () {
            Route::get('trashed', [AdminProductController::class, 'trashed'])->name('admin.products.trashed');
            Route::patch('{product}/restore', [AdminProductController::class, 'restore'])->whereNumber('product')->name('admin.products.restore');
            Route::delete('{product}/force', [AdminProductController::class, 'forceDestroy'])->whereNumber('product')->name('admin.products.force-destroy');
            Route::get('/', [AdminProductController::class, 'index']);
            Route::post('/', [AdminProductController::class, 'store']);
            Route::get('{product}', [AdminProductController::class, 'show'])->whereNumber('product');
            Route::put('{product}', [AdminProductController::class, 'update'])->whereNumber('product');
            Route::patch('{product}', [AdminProductController::class, 'update'])->whereNumber('product');
            Route::delete('{product}', [AdminProductController::class, 'destroy'])->whereNumber('product');
        });
    });
});
