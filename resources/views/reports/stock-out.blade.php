@extends('layouts.app')

@section('title', 'Laporan Stok Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Laporan Stok Keluar</h2>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.stock-out') }}" class="row g-3">
            <div class="col-md-2">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-2">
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
            <div class="col-md-2">
                <label class="form-label">Tipe</label>
                <select name="type" class="form-control">
                    <option value="">Semua Tipe</option>
                    <option value="penjualan" @if(request('type') === 'penjualan') selected @endif>Penjualan</option>
                    <option value="retur" @if(request('type') === 'retur') selected @endif>Retur</option>
                    <option value="rusak" @if(request('type') === 'rusak') selected @endif>Rusak</option>
                    <option value="lainnya" @if(request('type') === 'lainnya') selected @endif>Lainnya</option>
                </select>
            </div>
            <div class="col-md-2">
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
                    <th>Tipe</th>
                    <th>User</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stockOuts as $item)
                    <tr>
                        <td>{{ ($stockOuts->currentPage()-1) * $stockOuts->perPage() + $loop->iteration }}</td>
                        <td><strong>{{ $item->reference_no }}</strong></td>
                        <td>{{ $item->product->name }}</td>
                        <td><span class="badge bg-danger">{{ $item->quantity }}</span></td>
                        <td><span class="badge bg-secondary">{{ $item->getTypeLabel() }}</span></td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data stok keluar</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($stockOuts->count() > 0)
    <div class="d-flex justify-content-center mt-4">
        {{ $stockOuts->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
