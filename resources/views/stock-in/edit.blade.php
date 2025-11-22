@extends('layouts.app')

@section('title', 'Edit Stok Masuk')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h2>Edit Stok Masuk</h2>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('stock-in.update', $stockIn->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Produk</label>
                        <input type="text" class="form-control" value="{{ $stockIn->product->name }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah *</label>
                        <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                            value="{{ old('quantity', $stockIn->quantity) }}" min="1" required>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Per Unit</label>
                        <input type="number" name="cost_per_unit" class="form-control @error('cost_per_unit') is-invalid @enderror" 
                            value="{{ old('cost_per_unit', $stockIn->cost_per_unit) }}" min="0" step="0.01">
                        @error('cost_per_unit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Supplier</label>
                        <input type="text" name="supplier" class="form-control @error('supplier') is-invalid @enderror" 
                            value="{{ old('supplier', $stockIn->supplier) }}">
                        @error('supplier')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                            rows="4">{{ old('notes', $stockIn->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('stock-in.show', $stockIn->id) }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
