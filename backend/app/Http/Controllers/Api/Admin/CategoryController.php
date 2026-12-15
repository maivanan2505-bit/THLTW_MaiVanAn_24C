<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

class CategoryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $categories = Category::query()
            ->with(['parent', 'children'])
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search').'%'))
            ->when($request->has('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
            ->orderBy('sort_order')
            ->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return CategoryResource::collection($categories);
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        $category = Category::create($request->validated());

        return (new CategoryResource($category->refresh()))
            ->additional(['message' => 'Thêm danh mục thành công.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Category $category): JsonResource
    {
        $category->load([
            'parent',
            'children' => fn ($query) => $query->orderBy('sort_order'),
        ]);

        return new CategoryResource($category);
    }

    public function update(CategoryRequest $request, Category $category): JsonResource
    {
        $category->update($request->validated());

        return (new CategoryResource($category->refresh()->load(['parent', 'children'])))
            ->additional(['message' => 'Cập nhật danh mục thành công.']);
    }

    public function destroy(Category $category): Response
    {
        $category->delete();

        return response()->noContent();
    }

    public function trashed(Request $request): AnonymousResourceCollection
    {
        $categories = Category::onlyTrashed()
            ->with(['parent' => fn ($query) => $query->withTrashed()])
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search').'%'))
            ->orderByDesc('deleted_at')
            ->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return CategoryResource::collection($categories);
    }

    public function restore(int $category): JsonResource
    {
        $model = Category::onlyTrashed()->findOrFail($category);
        $model->restore();

        return (new CategoryResource($model->refresh()->load(['parent', 'children'])))
            ->additional(['message' => 'Đã khôi phục danh mục.']);
    }

    public function forceDestroy(int $category): Response
    {
        $model = Category::onlyTrashed()->findOrFail($category);

        abort_if($model->children()->withTrashed()->exists(), 409, 'Không thể xóa vĩnh viễn danh mục còn danh mục con.');
        abort_if($model->products()->withTrashed()->exists(), 409, 'Không thể xóa vĩnh viễn danh mục còn sản phẩm.');

        $model->forceDelete();

        return response()->noContent();
    }
}
