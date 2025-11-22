@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2>{{ $product->name }}</h2>
    </div>
    <div class="col-md-4 text-end">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form method="POST" action="{{ route('products.destroy', $product->id) }}" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?');">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        @endif
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Kode</label>
                    <p class="text-muted">{{ $product->code }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Kategori</label>
                    <p class="text-muted">{{ $product->category->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Harga</label>
                    <p class="text-muted">Rp {{ $product->getFormattedPriceAttribute() }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Satuan</label>
                    <p class="text-muted">{{ $product->unit }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Status</label>
                    <p>
                        @if($product->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="card stat-card" style="border-left-color: #3498db;">
            <div class="card-body">
                <div class="stat-value" style="color: #3498db;">{{ $product->stock }}</div>
                <div class="stat-label">Stok Saat Ini</div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Deskripsi</h5>
            </div>
            <div class="card-body">
                {{ $product->description ?? 'Tidak ada deskripsi' }}
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Pergerakan Stok Terbaru</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Tipe</th>
                            <th>Qty</th>
                            <th>Stok Sebelum</th>
                            <th>Stok Sesudah</th>
                            <th>User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMovements as $movement)
                            <tr>
                                <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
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
                                <td colspan="6" class="text-center text-muted py-3">Tidak ada pergerakan stok</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
