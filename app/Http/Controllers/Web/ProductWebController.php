<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductWebController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    public function index(): View
    {
        return view('products.index', [
            'products' => $this->productService->index(15),
        ]);
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->productService->store($request->validated());

        return redirect()->route('products.index')
            ->with('status', 'Produit créé avec succès.');
    }

    public function edit(int $id): View
    {
        return view('products.edit', [
            'product' => $this->productService->show($id),
        ]);
    }

    public function update(UpdateProductRequest $request, int $id): RedirectResponse
    {
        $product = $this->productService->show($id);
        $this->productService->update($product, $request->validated());

        return redirect()->route('products.index')
            ->with('status', 'Produit mis à jour avec succès.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $product = $this->productService->show($id);
        $this->productService->destroy($product);

        return redirect()->route('products.index')
            ->with('status', 'Produit supprimé avec succès.');
    }
}
