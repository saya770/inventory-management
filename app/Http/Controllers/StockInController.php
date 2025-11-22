<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with('product', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('stock-in.index', compact('stockIns'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('stock-in.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'cost_per_unit' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $validated['created_by'] = auth()->id();
            $validated['total_cost'] = $validated['cost_per_unit'] ? 
                ($validated['cost_per_unit'] * $validated['quantity']) : null;

            $product = Product::findOrFail($validated['product_id']);
            $stockBefore = $product->stock;

            $stockIn = StockIn::create($validated);

            // Update stock produk
            $product->increment('stock', $validated['quantity']);

            // Catat pergerakan stok
            StockMovement::create([
                'product_id' => $validated['product_id'],
                'type' => 'masuk',
                'quantity' => $validated['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $product->stock,
                'user_id' => auth()->id(),
                'notes' => 'Stok masuk dari ' . ($validated['supplier'] ?? 'supplier tidak diketahui'),
            ]);

            DB::commit();

            return redirect()->route('stock-in.index')
                ->with('success', 'Stok masuk berhasil dicatat');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(StockIn $stockIn)
    {
        $stockIn->load('product', 'user');
        return view('stock-in.show', compact('stockIn'));
    }

    public function edit(StockIn $stockIn)
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('stock-in.edit', compact('stockIn', 'products'));
    }

    public function update(Request $request, StockIn $stockIn)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'cost_per_unit' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $quantityDifference = $validated['quantity'] - $stockIn->quantity;
            $product = $stockIn->product;

            $validated['total_cost'] = $validated['cost_per_unit'] ?
                ($validated['cost_per_unit'] * $validated['quantity']) : null;

            $stockBefore = $product->stock;
            $stockIn->update($validated);

            if ($quantityDifference !== 0) {
                $product->increment('stock', $quantityDifference);

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'masuk',
                    'quantity' => $quantityDifference,
                    'stock_before' => $stockBefore,
                    'stock_after' => $product->stock,
                    'user_id' => auth()->id(),
                    'notes' => 'Perubahan stok masuk',
                ]);
            }

            DB::commit();

            return redirect()->route('stock-in.show', $stockIn->id)
                ->with('success', 'Stok masuk berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(StockIn $stockIn)
    {
        try {
            DB::beginTransaction();

            $product = $stockIn->product;
            $stockBefore = $product->stock;

            $product->decrement('stock', $stockIn->quantity);

            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'keluar',
                'quantity' => $stockIn->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $product->stock,
                'user_id' => auth()->id(),
                'notes' => 'Pembatalan stok masuk',
            ]);

            $stockIn->delete();

            DB::commit();

            return redirect()->route('stock-in.index')
                ->with('success', 'Stok masuk berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
