<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = Product::query()
            ->with(['category', 'brand'])
            ->when($request->filled('search'), fn ($query) => $query->where(fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%')->orWhere('sku', 'like', '%'.$request->string('search').'%')))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('brand_id'), fn ($query) => $query->where('brand_id', $request->integer('brand_id')))
            ->when($request->has('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
            ->orderByDesc('created_at')
            ->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return ProductResource::collection($products);
    }

    public function store(ProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        return (new ProductResource($product->refresh()->load(['category', 'brand'])))
            ->additional(['message' => 'Thêm sản phẩm thành công.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Product $product): JsonResource
    {
        return new ProductResource($product->load(['category', 'brand']));
    }

    public function update(ProductRequest $request, Product $product): JsonResource
    {
        $product->update($request->validated());

        return (new ProductResource($product->refresh()->load(['category', 'brand'])))
            ->additional(['message' => 'Cập nhật sản phẩm thành công.']);
    }

    public function destroy(Product $product): Response
    {
        $product->delete();

        return response()->noContent();
    }

    public function trashed(Request $request): AnonymousResourceCollection
    {
        $products = Product::onlyTrashed()
            ->with([
                'category' => fn ($query) => $query->withTrashed(),
                'brand' => fn ($query) => $query->withTrashed(),
            ])
            ->when($request->filled('search'), fn ($query) => $query->where(fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%')->orWhere('sku', 'like', '%'.$request->string('search').'%')))
            ->orderByDesc('deleted_at')
            ->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return ProductResource::collection($products);
    }

    public function restore(int $product): JsonResource
    {
        $model = Product::onlyTrashed()->findOrFail($product);
        $model->restore();

        return (new ProductResource($model->refresh()->load(['category', 'brand'])))
            ->additional(['message' => 'Đã khôi phục sản phẩm.']);
    }

    public function forceDestroy(int $product): Response
    {
        $model = Product::onlyTrashed()->findOrFail($product);

        abort_if($model->orderItems()->exists(), 409, 'Không thể xóa vĩnh viễn sản phẩm đã có trong đơn hàng.');
        abort_if(DB::table('cart_items')->where('product_id', $model->id)->exists(), 409, 'Không thể xóa vĩnh viễn sản phẩm còn trong giỏ hàng.');
        abort_if(DB::table('stock_document_items')->where('product_id', $model->id)->exists(), 409, 'Không thể xóa vĩnh viễn sản phẩm có lịch sử kho.');

        $model->forceDelete();

        return response()->noContent();
    }
}
