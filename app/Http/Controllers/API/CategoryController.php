<?php

namespace App\Http\Controllers\API;

use App\Helpers\ResponseFormatter;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function all(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'id' => ['nullable', 'integer'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'name' => ['nullable', 'string', 'max:255'],
            'show_product' => ['nullable', 'boolean'],
        ]);

        if (isset($filters['id'])) {
            $category = Category::with(['products'])->find($filters['id']);

            return $category
                ? ResponseFormatter::success($category, 'Data produk berhasil diambil')
                : ResponseFormatter::error(null, 'Data kategori produk tidak ada', 404);
        }

        $categories = Category::query()
            ->when($filters['name'] ?? null, fn ($q, $v) => $q->whereLike('name', "%{$v}%"))
            ->when($filters['show_product'] ?? false, fn ($q) => $q->with('products'))
            ->withCount('products');

        return ResponseFormatter::success(
            $categories->paginate($filters['limit'] ?? 6),
            'Data list kategori produk berhasil diambil'
        );
    }
}
