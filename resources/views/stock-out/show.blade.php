@extends('layouts.app')

@section('title', 'Detail Stok Keluar')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2>Detail Stok Keluar</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('stock-out.edit', $stockOut->id) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit
        </a>
        <form method="POST" action="{{ route('stock-out.destroy', $stockOut->id) }}" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?');">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </form>
        <a href="{{ route('stock-out.index') }}" class="btn btn-secondary">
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
                    <p class="text-muted">{{ $stockOut->reference_no }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Produk</label>
                    <p class="text-muted">{{ $stockOut->product->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah</label>
                    <p class="text-muted"><span class="badge bg-danger">{{ $stockOut->quantity }}</span></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tipe</label>
                    <p class="text-muted">{{ $stockOut->getTypeLabel() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">User</label>
                    <p class="text-muted">{{ $stockOut->user->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal</label>
                    <p class="text-muted">{{ $stockOut->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@if($stockOut->notes)
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Catatan</h5>
        </div>
        <div class="card-body">
            {{ $stockOut->notes }}
        </div>
    </div>
@endif
@endsection
