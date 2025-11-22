@extends('layouts.app')

@section('title', 'Edit Stok Keluar')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h2>Edit Stok Keluar</h2>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('stock-out.update', $stockOut->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Produk</label>
                        <input type="text" class="form-control" value="{{ $stockOut->product->name }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah *</label>
                        <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                            value="{{ old('quantity', $stockOut->quantity) }}" min="1" required>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipe Stok Keluar *</label>
                        <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="penjualan" @if(old('type', $stockOut->type) === 'penjualan') selected @endif>Penjualan</option>
                            <option value="retur" @if(old('type', $stockOut->type) === 'retur') selected @endif>Retur</option>
                            <option value="rusak" @if(old('type', $stockOut->type) === 'rusak') selected @endif>Rusak</option>
                            <option value="lainnya" @if(old('type', $stockOut->type) === 'lainnya') selected @endif>Lainnya</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                            rows="4">{{ old('notes', $stockOut->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('stock-out.show', $stockOut->id) }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
