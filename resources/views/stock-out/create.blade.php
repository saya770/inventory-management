@extends('layouts.app')

@section('title', 'Tambah Stok Keluar')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h2>Tambah Stok Keluar</h2>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('stock-out.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Produk *</label>
                        <select name="product_id" class="form-control @error('product_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" @if(old('product_id') == $product->id) selected @endif>
                                    {{ $product->code }} - {{ $product->name }} (Stok: {{ $product->stock }})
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
                        <label class="form-label">Tipe Stok Keluar *</label>
                        <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="penjualan" @if(old('type') === 'penjualan') selected @endif>Penjualan</option>
                            <option value="retur" @if(old('type') === 'retur') selected @endif>Retur</option>
                            <option value="rusak" @if(old('type') === 'rusak') selected @endif>Rusak</option>
                            <option value="lainnya" @if(old('type') === 'lainnya') selected @endif>Lainnya</option>
                        </select>
                        @error('type')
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
                        <a href="{{ route('stock-out.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
