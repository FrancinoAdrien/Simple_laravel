<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\StoreSaleRequest;
use App\Http\Resources\SaleResource;
use App\Services\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SaleController extends Controller
{
    public function __construct(
        private readonly SaleService $saleService
    ) {}

    /**
     * GET /api/sales
     */
    public function index(): AnonymousResourceCollection
    {
        return SaleResource::collection($this->saleService->index());
    }

    /**
     * POST /api/sales
     */
    public function store(StoreSaleRequest $request): JsonResponse
    {
        $sale = $this->saleService->store($request->validated());

        return (new SaleResource($sale))
            ->response()
            ->setStatusCode(201);
    }
}
