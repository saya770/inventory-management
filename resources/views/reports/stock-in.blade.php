@extends('layouts.app')

@section('title', 'Laporan Stok Masuk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Laporan Stok Masuk</h2>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.stock-in') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Produk</label>
                <select name="product_id" class="form-control">
                    <option value="">Semua Produk</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" @if(request('product_id') == $product->id) selected @endif>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>No Referensi</th>
                    <th>Produk</th>
                    <th width="80">Qty</th>
                    <th>Supplier</th>
                    <th>Harga Per Unit</th>
                    <th>Total Biaya</th>
                    <th>User</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stockIns as $item)
                    <tr>
                        <td>{{ ($stockIns->currentPage()-1) * $stockIns->perPage() + $loop->iteration }}</td>
                        <td><strong>{{ $item->reference_no }}</strong></td>
                        <td>{{ $item->product->name }}</td>
                        <td><span class="badge bg-success">{{ $item->quantity }}</span></td>
                        <td>{{ $item->supplier ?? '-' }}</td>
                        <td>{{ $item->cost_per_unit ? 'Rp ' . number_format($item->cost_per_unit, 0, ',', '.') : '-' }}</td>
                        <td>{{ $item->total_cost ? 'Rp ' . number_format($item->total_cost, 0, ',', '.') : '-' }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Tidak ada data stok masuk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($stockIns->count() > 0)
    <div class="d-flex justify-content-center mt-4">
        {{ $stockIns->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
