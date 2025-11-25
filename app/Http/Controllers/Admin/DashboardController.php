<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $data = $this->dashboardService->getDashboardData();

        return view('admin.dashboard', [
            'totalVendors' => $data['totalVendors'],
            'totalCustomers' => $data['totalCustomers'],
            'totalOrdersByStatus' => $data['totalOrdersByStatus'],
            'totalOrders' => $data['totalOrders']
        ]);

    }
}
