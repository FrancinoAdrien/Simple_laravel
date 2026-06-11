<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AiReportService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AiReportService $aiReportService
    ) {}

    /**
     * Affiche le tableau de bord avec les statistiques de ventes et les produits à faible stock.
     */
    public function index(): View
    {
        return view('dashboard', [
            'salesToday'  => $this->aiReportService->salesToday(),
            'salesMonth'  => $this->aiReportService->salesMonth(),
            'topProducts' => $this->aiReportService->topProducts(5),
            'lowStock'    => $this->aiReportService->lowStock(10),
        ]);
    }
}
