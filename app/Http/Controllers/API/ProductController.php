<?php

namespace App\Http\Controllers\API;

use App\Helpers\ResponseFormatter;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function all(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'id' => ['nullable', 'integer'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'name' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'categories' => ['nullable', 'integer'],
        ]);

        if (isset($filters['id'])) {
            $product = Product::with(['category', 'galleries'])->find($filters['id']);

            return $product
                ? ResponseFormatter::success($product, 'Data produk berhasil diambil')
                : ResponseFormatter::error(null, 'Data produk tidak ada', 404);
        }

        $products = Product::with(['category', 'galleries'])
            ->when($filters['name'] ?? null, fn ($q, $v) => $q->whereLike('name', "%{$v}%"))
            ->when($filters['subtitle'] ?? null, fn ($q, $v) => $q->whereLike('subtitle', "%{$v}%"))
            ->when($filters['description'] ?? null, fn ($q, $v) => $q->whereLike('description', "%{$v}%"))
            ->when($filters['categories'] ?? null, fn ($q, $v) => $q->where('categories_id', $v));

        return ResponseFormatter::success(
            $products->paginate($filters['limit'] ?? 6),
            'Data list produk berhasil diambil'
        );
    }
}
