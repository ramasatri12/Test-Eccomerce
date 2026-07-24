<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    use ApiResponse;

    // Public: GET /api/products
    public function index(): JsonResponse
    {
        $products = Product::all();
        // Membungkus resource collection dengan $this->successResponse
        return $this->successResponse(ProductResource::collection($products));
    }

    // Public: GET /api/products/{id}
    public function show($id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->errorResponse('Produk tidak ditemukan', null, 404);
        }

        return $this->successResponse(new ProductResource($product));
    }

    // Admin Only: POST /api/products
    public function store(ProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());
        return $this->successResponse(new ProductResource($product), 201);
    }

    // Admin Only: PUT /api/products/{id}
    public function update(ProductRequest $request, $id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->errorResponse('Produk tidak ditemukan', null, 404);
        }

        $product->update($request->validated());
        return $this->successResponse(new ProductResource($product));
    }

    // Admin Only: DELETE /api/products/{id}
    public function destroy($id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->errorResponse('Produk tidak ditemukan', null, 404);
        }

        $product->delete();
        return $this->successResponse(['message' => 'Produk berhasil dihapus']);
    }
}