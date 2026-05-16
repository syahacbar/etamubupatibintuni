<?php

namespace App\Http\Controllers;

use App\Services\BukuTamuService;

class DashboardController extends Controller
{
    public function __construct(protected BukuTamuService $bukuTamuService)
    {}

    public function index()
    {
        $statistics = $this->bukuTamuService->getDashboardStatistics();
        
        return view('dashboard.index', [
            'totalHariIni' => $statistics['hari_ini'],
            'totalBulanIni' => $statistics['bulan_ini'],
            'statusCounts' => $statistics['status'],
            'bulananData' => $statistics['bulanan'],
            'tamuTerbaru' => $statistics['terbaru'],
        ]);
    }
}
