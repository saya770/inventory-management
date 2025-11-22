@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-value">{{ $totalProducts }}</div>
                <div class="stat-label">Total Produk</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #e74c3c;">
            <div class="card-body">
                <div class="stat-value" style="color: #e74c3c;">{{ $lowStockProducts }}</div>
                <div class="stat-label">Stok Rendah</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #27ae60;">
            <div class="card-body">
                <div class="stat-value" style="color: #27ae60;">{{ $totalStockIn }}</div>
                <div class="stat-label">Total Stok Masuk</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #f39c12;">
            <div class="card-body">
                <div class="stat-value" style="color: #f39c12;">{{ $totalStockOut }}</div>
                <div class="stat-label">Total Stok Keluar</div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Pergerakan Stok Per Bulan</h5>
            </div>
            <div class="card-body">
                <canvas id="chartMovement"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Pergerakan Stok Terbaru</h5>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                @if($recentMovements->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentMovements as $movement)
                            <div class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>{{ $movement->product->name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $movement->getTypeLabel() }} • {{ $movement->user->name }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <strong class="@if($movement->type === 'masuk') text-success @else text-danger @endif">
                                            @if($movement->type === 'masuk')
                                                +{{ $movement->quantity }}
                                            @else
                                                -{{ $movement->quantity }}
                                            @endif
                                        </strong>
                                        <br>
                                        <small class="text-muted">{{ $movement->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center">Tidak ada pergerakan stok</p>
                @endif
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    const ctx = document.getElementById('chartMovement').getContext('2d');
    const chartData = {!! json_encode($chartData) !!};

    const labels = chartData.labels;
    const masukData = chartData.data.map(item => item.masuk);
    const keluarData = chartData.data.map(item => item.keluar);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Stok Masuk',
                    data: masukData,
                    borderColor: '#27ae60',
                    backgroundColor: 'rgba(39, 174, 96, 0.1)',
                    tension: 0.4,
                    fill: true,
                },
                {
                    label: 'Stok Keluar',
                    data: keluarData,
                    borderColor: '#e74c3c',
                    backgroundColor: 'rgba(231, 76, 60, 0.1)',
                    tension: 0.4,
                    fill: true,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                }
            }
        }
    });
</script>
@endsection
@endsection
