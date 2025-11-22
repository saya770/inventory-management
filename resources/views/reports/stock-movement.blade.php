@extends('layouts.app')

@section('title', 'Laporan Pergerakan Stok')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Laporan Pergerakan Stok</h2>
    <a href="{{ route('reports.export-stock-movement', request()->query()) }}" class="btn btn-success">
        <i class="fas fa-download"></i> Download PDF
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.stock-movement') }}" class="row g-3">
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
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Tipe</th>
                    <th width="80">Qty</th>
                    <th>Stok Sebelum</th>
                    <th>Stok Sesudah</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ ($movements->currentPage()-1) * $movements->perPage() + $loop->iteration }}</td>
                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $movement->product->name }}</td>
                        <td>
                            <span class="badge @if($movement->type === 'masuk') bg-success @else bg-danger @endif">
                                {{ $movement->getTypeLabel() }}
                            </span>
                        </td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->stock_before }}</td>
                        <td>{{ $movement->stock_after }}</td>
                        <td>{{ $movement->user->name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data pergerakan stok</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($movements->count() > 0)
    <div class="d-flex justify-content-center mt-4">
        {{ $movements->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
