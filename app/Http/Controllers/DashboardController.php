<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<=', 10)->count();
        $totalStockIn = StockIn::sum('quantity');
        $totalStockOut = StockOut::sum('quantity');

        $recentMovements = StockMovement::with('product', 'user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $chartData = [
            'labels' => [],
            'data' => [],
        ];

        // Data untuk chart stok in dan keluar per bulan
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $month = $date->format('M Y');
            $inCount = StockIn::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('quantity');
            $outCount = StockOut::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('quantity');

            $chartData['labels'][] = $month;
            $chartData['data'][] = [
                'masuk' => $inCount,
                'keluar' => $outCount,
            ];
        }

        return view('dashboard.index', [
            'totalProducts' => $totalProducts,
            'lowStockProducts' => $lowStockProducts,
            'totalStockIn' => $totalStockIn,
            'totalStockOut' => $totalStockOut,
            'recentMovements' => $recentMovements,
            'chartData' => $chartData,
        ]);
    }
}
