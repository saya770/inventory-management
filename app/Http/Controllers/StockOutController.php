<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    public function index()
    {
        $stockOuts = StockOut::with('product', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('stock-out.index', compact('stockOuts'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();
        return view('stock-out.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:penjualan,retur,rusak,lainnya',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $product = Product::findOrFail($validated['product_id']);

            if ($product->stock < $validated['quantity']) {
                throw new \Exception('Stok tidak cukup. Stok tersedia: ' . $product->stock);
            }

            $validated['created_by'] = auth()->id();
            $stockBefore = $product->stock;

            $stockOut = StockOut::create($validated);

            $product->decrement('stock', $validated['quantity']);

            StockMovement::create([
                'product_id' => $validated['product_id'],
                'type' => 'keluar',
                'quantity' => $validated['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $product->stock,
                'user_id' => auth()->id(),
                'notes' => 'Stok keluar - ' . $validated['type'],
            ]);

            DB::commit();

            return redirect()->route('stock-out.index')
                ->with('success', 'Stok keluar berhasil dicatat');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(StockOut $stockOut)
    {
        $stockOut->load('product', 'user');
        return view('stock-out.show', compact('stockOut'));
    }

    public function edit(StockOut $stockOut)
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();
        return view('stock-out.edit', compact('stockOut', 'products'));
    }

    public function update(Request $request, StockOut $stockOut)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:penjualan,retur,rusak,lainnya',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $product = $stockOut->product;
            $quantityDifference = $validated['quantity'] - $stockOut->quantity;

            if ($quantityDifference > 0 && $product->stock < $quantityDifference) {
                throw new \Exception('Stok tidak cukup untuk perubahan ini');
            }

            $stockBefore = $product->stock;
            $stockOut->update($validated);

            if ($quantityDifference !== 0) {
                $product->decrement('stock', $quantityDifference);

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'keluar',
                    'quantity' => abs($quantityDifference),
                    'stock_before' => $stockBefore,
                    'stock_after' => $product->stock,
                    'user_id' => auth()->id(),
                    'notes' => 'Perubahan stok keluar',
                ]);
            }

            DB::commit();

            return redirect()->route('stock-out.show', $stockOut->id)
                ->with('success', 'Stok keluar berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(StockOut $stockOut)
    {
        try {
            DB::beginTransaction();

            $product = $stockOut->product;
            $stockBefore = $product->stock;

            $product->increment('stock', $stockOut->quantity);

            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'masuk',
                'quantity' => $stockOut->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $product->stock,
                'user_id' => auth()->id(),
                'notes' => 'Pembatalan stok keluar',
            ]);

            $stockOut->delete();

            DB::commit();

            return redirect()->route('stock-out.index')
                ->with('success', 'Stok keluar berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
