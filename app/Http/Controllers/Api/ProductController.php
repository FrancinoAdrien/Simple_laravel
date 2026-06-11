<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    /**
     * GET /api/products
     */
    public function index(): AnonymousResourceCollection
    {
        return ProductResource::collection($this->productService->index());
    }

    /**
     * GET /api/products/{id}
     */
    public function show(int $id): ProductResource
    {
        return new ProductResource($this->productService->show($id));
    }

    /**
     * POST /api/products
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->productService->store($request->validated());

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * PUT /api/products/{id}
     */
    public function update(UpdateProductRequest $request, int $id): ProductResource
    {
        $product = $this->productService->show($id);

        return new ProductResource($this->productService->update($product, $request->validated()));
    }

    /**
     * DELETE /api/products/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $this->productService->destroy($this->productService->show($id));

        return response()->json(['message' => 'Produit supprimé avec succès.']);
    }
}
