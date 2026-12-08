<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\StoreCategoryRequest;
use App\Http\Requests\Api\Admin\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

class CategoryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $categories = Category::query()
            ->with('children')
            ->when($request->string('search')->isNotEmpty(), fn ($query) => $query->where('name', 'like', '%'.$request->string('search').'%'))
            ->when($request->has('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
            ->orderBy('sort_order')
            ->paginate(min($request->integer('per_page', 15), 100));

        return CategoryResource::collection($categories);
    }

    public function store(StoreCategoryRequest $request): JsonResource
    {
        return new CategoryResource(Category::create($request->validated()));
    }

    public function show(Category $category): JsonResource
    {
        return new CategoryResource($category->load('children'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): JsonResource
    {
        $category->update($request->validated());

        return new CategoryResource($category->refresh()->load('children'));
    }

    public function destroy(Category $category): Response
    {
        abort_if($category->products()->exists(), 409, 'Danh mục còn sản phẩm, không thể xóa.');
        abort_if($category->children()->exists(), 409, 'Danh mục còn danh mục con, không thể xóa.');

        $category->delete();

        return response()->noContent();
    }
}
