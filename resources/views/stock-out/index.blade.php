@extends('layouts.app')

@section('title', 'Stok Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Stok Keluar</h2>
    <a href="{{ route('stock-out.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Stok Keluar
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
                    <th>Tipe</th>
                    <th>Tanggal</th>
                    <th>User</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stockOuts as $item)
                    <tr>
                        <td>{{ ($stockOuts->currentPage()-1) * $stockOuts->perPage() + $loop->iteration }}</td>
                        <td><strong>{{ $item->reference_no }}</strong></td>
                        <td>{{ $item->product->name }}</td>
                        <td><span class="badge bg-danger">{{ $item->quantity }}</span></td>
                        <td>
                            <span class="badge bg-secondary">{{ $item->getTypeLabel() }}</span>
                        </td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>
                            <a href="{{ route('stock-out.show', $item->id) }}" class="btn btn-sm btn-info" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('stock-out.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('stock-out.destroy', $item->id) }}" style="display: inline;">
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
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data stok keluar</td>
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
