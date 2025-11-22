<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function stock()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get();
        
        return view('reports.stock', compact('products'));
    }

    public function stockMovement(Request $request)
    {
        $query = StockMovement::with('product', 'user');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $movements = $query->orderBy('created_at', 'desc')->paginate(50);
        $products = Product::orderBy('name')->get();

        return view('reports.stock-movement', compact('movements', 'products'));
    }

    public function stockIn(Request $request)
    {
        $query = StockIn::with('product', 'user');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $stockIns = $query->orderBy('created_at', 'desc')->paginate(50);
        $products = Product::orderBy('name')->get();

        return view('reports.stock-in', compact('stockIns', 'products'));
    }

    public function stockOut(Request $request)
    {
        $query = StockOut::with('product', 'user');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $stockOuts = $query->orderBy('created_at', 'desc')->paginate(50);
        $products = Product::orderBy('name')->get();

        return view('reports.stock-out', compact('stockOuts', 'products'));
    }

    public function exportStock()
    {
        $products = Product::with('category')->orderBy('name')->get();
        
        $pdf = Pdf::loadView('reports.export.stock', compact('products'))
            ->setPaper('a4', 'landscape');
        
        return $pdf->download('laporan-stok-' . now()->format('Y-m-d-His') . '.pdf');
    }

    public function exportStockMovement(Request $request)
    {
        $query = StockMovement::with('product', 'user');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $movements = $query->orderBy('created_at', 'desc')->get();
        
        $pdf = Pdf::loadView('reports.export.stock-movement', compact('movements'))
            ->setPaper('a4', 'landscape');
        
        return $pdf->download('laporan-pergerakan-stok-' . now()->format('Y-m-d-His') . '.pdf');
    }
}
