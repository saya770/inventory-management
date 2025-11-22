@extends('layouts.app')

@section('title', 'Detail Stok Masuk')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2>Detail Stok Masuk</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('stock-in.edit', $stockIn->id) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit
        </a>
        <form method="POST" action="{{ route('stock-in.destroy', $stockIn->id) }}" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?');">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </form>
        <a href="{{ route('stock-in.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">No Referensi</label>
                    <p class="text-muted">{{ $stockIn->reference_no }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Produk</label>
                    <p class="text-muted">{{ $stockIn->product->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah</label>
                    <p class="text-muted"><span class="badge bg-success">{{ $stockIn->quantity }}</span></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Supplier</label>
                    <p class="text-muted">{{ $stockIn->supplier ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Harga Per Unit</label>
                    <p class="text-muted">{{ $stockIn->cost_per_unit ? 'Rp ' . number_format($stockIn->cost_per_unit, 0, ',', '.') : '-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Total Biaya</label>
                    <p class="text-muted">{{ $stockIn->total_cost ? 'Rp ' . number_format($stockIn->total_cost, 0, ',', '.') : '-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">User</label>
                    <p class="text-muted">{{ $stockIn->user->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal</label>
                    <p class="text-muted">{{ $stockIn->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@if($stockIn->notes)
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Catatan</h5>
        </div>
        <div class="card-body">
            {{ $stockIn->notes }}
        </div>
    </div>
@endif
@endsection
