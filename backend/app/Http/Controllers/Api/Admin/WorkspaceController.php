<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class WorkspaceController extends Controller
{
    private const RESOURCES = [
        'users' => ['table' => 'members', 'search' => ['full_name', 'email', 'phone'], 'fields' => ['full_name', 'email', 'phone', 'address', 'status'], 'rules' => ['full_name' => 'required|string|max:150', 'email' => 'required|email|max:150', 'phone' => 'nullable|string|max:20', 'address' => 'nullable|string|max:255', 'status' => 'sometimes|integer|in:0,1']],
        'orders' => ['table' => 'orders', 'search' => ['order_number', 'customer_name', 'customer_phone'], 'fields' => ['status'], 'rules' => ['status' => 'required|string|in:waiting_confirmation,confirmed,shipping,completed,cancelled']],
        'promotions' => ['table' => 'promotions', 'search' => ['name', 'code'], 'fields' => ['code', 'name', 'discount_type', 'discount_value', 'minimum_order_amount', 'maximum_discount_amount', 'usage_limit', 'starts_at', 'ends_at', 'is_active'], 'rules' => ['code' => 'required|string|max:255', 'name' => 'required|string|max:255', 'discount_type' => 'required|string|in:percent,fixed', 'discount_value' => 'required|numeric|min:0', 'minimum_order_amount' => 'sometimes|numeric|min:0', 'maximum_discount_amount' => 'nullable|numeric|min:0', 'usage_limit' => 'nullable|integer|min:1', 'starts_at' => 'nullable|date', 'ends_at' => 'nullable|date|after_or_equal:starts_at', 'is_active' => 'sometimes|boolean']],
        'post-categories' => ['table' => 'post_categories', 'search' => ['name', 'slug'], 'fields' => ['name', 'slug', 'description', 'is_active'], 'rules' => ['name' => 'required|string|max:255', 'slug' => 'required|string|max:255', 'description' => 'nullable|string', 'is_active' => 'sometimes|boolean']],
        'posts' => ['table' => 'posts', 'search' => ['title', 'slug'], 'fields' => ['post_category_id', 'title', 'slug', 'excerpt', 'content', 'thumbnail_path', 'status', 'published_at'], 'rules' => ['post_category_id' => 'nullable|integer|exists:post_categories,id', 'title' => 'required|string|max:255', 'slug' => 'required|string|max:255', 'excerpt' => 'nullable|string', 'content' => 'required|string', 'thumbnail_path' => 'nullable|string|max:255', 'status' => 'required|string|in:draft,published', 'published_at' => 'nullable|date']],
        'pages' => ['table' => 'pages', 'search' => ['title', 'slug'], 'fields' => ['title', 'slug', 'content', 'status'], 'rules' => ['title' => 'required|string|max:255', 'slug' => 'required|string|max:255', 'content' => 'required|string', 'status' => 'required|string|in:draft,published']],
        'menus' => ['table' => 'menus', 'search' => ['name', 'location'], 'fields' => ['name', 'location', 'is_active'], 'rules' => ['name' => 'required|string|max:255', 'location' => 'required|string|max:50', 'is_active' => 'sometimes|boolean']],
        'banners' => ['table' => 'banners', 'search' => ['title', 'alt_text'], 'fields' => ['title', 'image_path', 'link_url', 'alt_text', 'sort_order', 'starts_at', 'ends_at', 'is_active'], 'rules' => ['title' => 'required|string|max:255', 'image_path' => 'required|string|max:255', 'link_url' => 'nullable|string|max:255', 'alt_text' => 'nullable|string|max:255', 'sort_order' => 'sometimes|integer|min:0', 'starts_at' => 'nullable|date', 'ends_at' => 'nullable|date|after_or_equal:starts_at', 'is_active' => 'sometimes|boolean']],
        'contacts' => ['table' => 'contact_messages', 'search' => ['name', 'email', 'subject', 'message'], 'fields' => ['status', 'admin_response'], 'rules' => ['status' => 'required|string|in:new,read,replied,closed', 'admin_response' => 'nullable|string']],
        'stock' => ['table' => 'stock_documents', 'search' => ['document_number', 'reason', 'notes'], 'fields' => [], 'rules' => []],
    ];

    public function dashboard(): JsonResponse
    {
        return response()->json(['data' => [
            'products' => DB::table('products')->count(),
            'members' => DB::table('members')->count(),
            'orders' => DB::table('orders')->count(),
            'pending_orders' => DB::table('orders')->where('status', 'waiting_confirmation')->count(),
            'revenue' => (float) DB::table('orders')->where('status', 'completed')->sum('total'),
            'recent_orders' => DB::table('orders')->orderByDesc('placed_at')->limit(5)->get(),
        ]]);
    }

    public function index(Request $request, string $resource): JsonResponse
    {
        $config = $this->config($resource);
        $query = DB::table($config['table']);
        if ($resource === 'stock') {
            $query = DB::table('stock_documents as sd')
                ->leftJoin('stock_document_items as sdi', 'sdi.stock_document_id', '=', 'sd.id')
                ->leftJoin('products as p', 'p.id', '=', 'sdi.product_id')
                ->select('sd.*', 'p.name as product_name', 'sdi.quantity');
        }
        if ($request->filled('search')) {
            $term = '%'.$request->string('search')->toString().'%';
            $query->where(function ($builder) use ($config, $term) {
                foreach ($config['search'] as $column) $builder->orWhere($column, 'like', $term);
            });
        }
        if ($request->has('status') && in_array('status', $config['fields'], true)) $query->where('status', $request->input('status'));
        if ($resource === 'stock') $query->addSelect('stock_documents.*');
        return response()->json($query->orderByDesc($resource === 'stock' ? 'sd.id' : 'id')->paginate(min(max($request->integer('per_page', 10), 1), 100)));
    }

    public function show(string $resource, int $id): JsonResponse
    {
        $config = $this->config($resource);
        $row = DB::table($config['table'])->where('id', $id)->first();
        abort_unless($row, 404, 'Khong tim thay du lieu.');
        if ($resource === 'orders') $row->items = DB::table('order_items')->where('order_id', $id)->get();
        if ($resource === 'menus') $row->items = DB::table('menu_items')->where('menu_id', $id)->orderBy('sort_order')->get();
        return response()->json(['data' => $row]);
    }

    public function store(Request $request, string $resource): JsonResponse
    {
        abort_if(in_array($resource, ['users', 'orders', 'stock', 'contacts'], true), 405);
        $config = $this->config($resource);
        $data = Validator::make($request->all(), $this->rules($resource, $config['rules']))->validate();
        $id = DB::table($config['table'])->insertGetId($data + ['created_at' => now(), 'updated_at' => now()]);
        return response()->json(['data' => DB::table($config['table'])->where('id', $id)->first()], 201);
    }

    public function update(Request $request, string $resource, int $id): JsonResponse
    {
        $config = $this->config($resource);
        $current = DB::table($config['table'])->where('id', $id)->first();
        abort_unless($current, 404, 'Khong tim thay du lieu.');
        $rules = $this->rules($resource, $config['rules'], $id);
        if ($resource === 'orders') {
            $allowed = ['waiting_confirmation' => ['confirmed', 'cancelled'], 'confirmed' => ['shipping', 'cancelled'], 'shipping' => ['completed', 'cancelled'], 'completed' => [], 'cancelled' => []];
            $next = $request->input('status');
            abort_unless(in_array($next, $allowed[$current->status] ?? [], true), 422, 'Trang thai don hang khong hop le.');
        }
        $data = Validator::make($request->all(), $rules)->validate();
        DB::table($config['table'])->where('id', $id)->update($data + ['updated_at' => now()]);
        if ($resource === 'orders') DB::table('order_status_histories')->insert(['order_id' => $id, 'old_status' => $current->status, 'new_status' => $data['status'], 'created_at' => now(), 'updated_at' => now()]);
        return response()->json(['data' => DB::table($config['table'])->where('id', $id)->first()]);
    }

    public function destroy(string $resource, int $id): JsonResponse
    {
        abort_if(in_array($resource, ['orders', 'stock'], true), 405);
        $config = $this->config($resource);
        abort_unless(DB::table($config['table'])->where('id', $id)->exists(), 404);
        DB::table($config['table'])->where('id', $id)->delete();
        return response()->json([], 204);
    }

    public function settings(): JsonResponse
    {
        return response()->json(['data' => DB::table('site_settings')->orderBy('key')->get()]);
    }

    public function saveSettings(Request $request): JsonResponse
    {
        $data = Validator::make($request->all(), ['settings' => 'required|array', 'settings.*.key' => 'required|string|max:255', 'settings.*.value' => 'nullable|string', 'settings.*.type' => 'required|string|max:30'])->validate();
        foreach ($data['settings'] as $setting) {
            $values = ['value' => $setting['value'] ?? null, 'type' => $setting['type'], 'updated_at' => now()];
            $query = DB::table('site_settings')->where('key', $setting['key']);
            if ($query->exists()) $query->update($values);
            else DB::table('site_settings')->insert($values + ['key' => $setting['key'], 'created_at' => now()]);
        }
        return $this->settings();
    }

    private function config(string $resource): array
    {
        abort_unless(isset(self::RESOURCES[$resource]), 404, 'Tai nguyen quan tri khong ton tai.');
        return self::RESOURCES[$resource];
    }

    private function rules(string $resource, array $rules, ?int $ignoreId = null): array
    {
        $uniqueField = match ($resource) {
            'users' => 'email',
            'promotions' => 'code',
            'post-categories', 'posts', 'pages' => 'slug',
            default => null,
        };
        if ($uniqueField && isset($rules[$uniqueField])) {
            $unique = Rule::unique(self::RESOURCES[$resource]['table'], $uniqueField);
            if ($ignoreId) $unique->ignore($ignoreId);
            $rules[$uniqueField] = [$rules[$uniqueField], $unique];
        }
        return $rules;
    }
}
