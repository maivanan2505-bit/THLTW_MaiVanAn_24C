<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BrandRequest;
use App\Http\Resources\BrandResource;
use App\Models\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

class BrandController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $brands = Brand::query()
            ->withCount('products')
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search').'%'))
            ->when($request->has('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
            ->orderBy('name')
            ->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return BrandResource::collection($brands);
    }

    public function store(BrandRequest $request): JsonResponse
    {
        $brand = Brand::create($request->validated());

        return (new BrandResource($brand->refresh()))
            ->additional(['message' => 'Thêm thương hiệu thành công.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Brand $brand): JsonResource
    {
        return new BrandResource($brand->loadCount('products'));
    }

    public function update(BrandRequest $request, Brand $brand): JsonResource
    {
        $brand->update($request->validated());

        return (new BrandResource($brand->refresh()))
            ->additional(['message' => 'Cập nhật thương hiệu thành công.']);
    }

    public function destroy(Brand $brand): Response
    {
        $brand->delete();

        return response()->noContent();
    }

    public function trashed(Request $request): AnonymousResourceCollection
    {
        $brands = Brand::onlyTrashed()
            ->withCount(['products' => fn ($query) => $query->withTrashed()])
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search').'%'))
            ->orderByDesc('deleted_at')
            ->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return BrandResource::collection($brands);
    }

    public function restore(int $brand): JsonResource
    {
        $model = Brand::onlyTrashed()->findOrFail($brand);
        $model->restore();

        return (new BrandResource($model->refresh()))
            ->additional(['message' => 'Đã khôi phục thương hiệu.']);
    }

    public function forceDestroy(int $brand): Response
    {
        $model = Brand::onlyTrashed()->findOrFail($brand);

        abort_if($model->products()->withTrashed()->exists(), 409, 'Không thể xóa vĩnh viễn thương hiệu còn sản phẩm.');

        $model->forceDelete();

        return response()->noContent();
    }
}
