<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AiReportService;
use Illuminate\Http\JsonResponse;

class AiController extends Controller
{
    public function __construct(
        private readonly AiReportService $aiReportService
    ) {}

    /**
     * GET /api/ai/sales/today
     */
    public function salesToday(): JsonResponse
    {
        return response()->json($this->aiReportService->salesToday());
    }

    /**
     * GET /api/ai/sales/month
     */
    public function salesMonth(): JsonResponse
    {
        return response()->json($this->aiReportService->salesMonth());
    }

    /**
     * GET /api/ai/top-products
     */
    public function topProducts(): JsonResponse
    {
        $limit = (int) request()->query('limit', 10);

        return response()->json($this->aiReportService->topProducts($limit));
    }

    /**
     * GET /api/ai/low-stock
     */
    public function lowStock(): JsonResponse
    {
        $threshold = (int) request()->query('threshold', 5);

        return response()->json($this->aiReportService->lowStock($threshold));
    }
}
