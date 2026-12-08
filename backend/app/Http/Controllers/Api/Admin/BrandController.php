<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\StoreBrandRequest;
use App\Http\Requests\Api\Admin\UpdateBrandRequest;
use App\Http\Resources\BrandResource;
use App\Models\Brand;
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
            ->paginate(min($request->integer('per_page', 15), 100));

        return BrandResource::collection($brands);
    }

    public function store(StoreBrandRequest $request): JsonResource
    {
        return new BrandResource(Brand::create($request->validated()));
    }

    public function show(Brand $brand): JsonResource
    {
        return new BrandResource($brand->loadCount('products'));
    }

    public function update(UpdateBrandRequest $request, Brand $brand): JsonResource
    {
        $brand->update($request->validated());

        return new BrandResource($brand->refresh());
    }

    public function destroy(Brand $brand): Response
    {
        abort_if($brand->products()->exists(), 409, 'Thương hiệu còn sản phẩm, không thể xóa.');

        $brand->delete();

        return response()->noContent();
    }
}
