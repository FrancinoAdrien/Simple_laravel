<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\StoreSaleRequest;
use App\Models\Product;
use App\Services\SaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleWebController extends Controller
{
    public function __construct(
        private readonly SaleService $saleService
    ) {}

    public function index(): View
    {
        return view('sales.index', [
            'sales' => $this->saleService->index(15),
        ]);
    }

    public function create(): View
    {
        return view('sales.create', [
            'products' => Product::where('stock_quantity', '>', 0)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreSaleRequest $request): RedirectResponse
    {
        try {
            $this->saleService->store($request->validated());

            return redirect()->route('sales.index')
                ->with('status', 'Vente enregistrée avec succès.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }
}
