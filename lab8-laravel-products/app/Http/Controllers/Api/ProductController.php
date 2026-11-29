<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price_min' => 'sometimes|numeric|min:0',
            'price_max' => 'sometimes|numeric|min:0',
            'sort' => 'sometimes|string|max:255',
            'direction' => 'sometimes|in:asc,desc',
            'page' => 'sometimes|integer|min:1',
        ]);
        if (isset($validated['price_min'], $validated['price_max']) && $validated['price_max'] < $validated['price_min']) {
            throw ValidationException::withMessages([
                'price_max' => 'The maximum price must be greater than or equal to the minimum price.',
            ]);
        }

        $query = Product::query();
        if (isset($validated['name']) && $validated['name'] !== '') {
            $query->where('name', 'like', '%'.$validated['name'].'%');
        }
        if (isset($validated['price_min'])) {
            $query->where('price', '>=', $validated['price_min']);
        }
        if (isset($validated['price_max'])) {
            $query->where('price', '<=', $validated['price_max']);
        }

        $allowed = ['id', 'name', 'price', 'quantity', 'created_at'];
        $applied = [];
        foreach (explode(',', $validated['sort'] ?? 'id') as $field) {
            $field = trim($field);
            if (in_array($field, $allowed, true) && ! in_array($field, $applied, true)) {
                $query->orderBy($field, $validated['direction'] ?? 'asc');
                $applied[] = $field;
            }
        }
        if (! in_array('id', $applied, true)) {
            $query->orderBy('id');
        }

        return ProductResource::collection($query->paginate(10)->withQueryString())->response();
    }

    public function store(ProductStoreRequest $request): JsonResponse
    {
        return (new ProductResource(Product::create($request->validated())))->response()->setStatusCode(201);
    }

    public function show(Product $product): JsonResponse
    {
        return (new ProductResource($product))->response();
    }

    public function update(ProductUpdateRequest $request, Product $product): JsonResponse
    {
        $product->update($request->validated());

        return (new ProductResource($product->fresh()))->response();
    }

    public function destroy(Product $product): Response
    {
        $product->delete();

        return response()->noContent();
    }
}
