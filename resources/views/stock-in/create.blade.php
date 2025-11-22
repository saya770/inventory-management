@extends('layouts.app')

@section('title', 'Tambah Stok Masuk')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h2>Tambah Stok Masuk</h2>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('stock-in.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Produk *</label>
                        <select name="product_id" class="form-control @error('product_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" @if(old('product_id') == $product->id) selected @endif>
                                    {{ $product->code }} - {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah *</label>
                        <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                            value="{{ old('quantity') }}" min="1" placeholder="0" required>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Per Unit</label>
                        <input type="number" name="cost_per_unit" class="form-control @error('cost_per_unit') is-invalid @enderror" 
                            value="{{ old('cost_per_unit') }}" min="0" step="0.01" placeholder="Opsional">
                        @error('cost_per_unit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Supplier</label>
                        <input type="text" name="supplier" class="form-control @error('supplier') is-invalid @enderror" 
                            value="{{ old('supplier') }}" placeholder="Nama supplier (opsional)">
                        @error('supplier')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                            rows="4" placeholder="Catatan (opsional)">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('stock-in.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
