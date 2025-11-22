@extends('layouts.app')

@section('title', 'Stok Masuk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Stok Masuk</h2>
    <a href="{{ route('stock-in.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Stok Masuk
    </a>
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
                    <th>Tanggal</th>
                    <th>User</th>
                    <th width="120">Aksi</th>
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
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>
                            <a href="{{ route('stock-in.show', $item->id) }}" class="btn btn-sm btn-info" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('stock-in.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('stock-in.destroy', $item->id) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus?');">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data stok masuk</td>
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
