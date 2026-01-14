@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Total Aset -->
    <div class="col-lg-4 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <div class="avatar-initial bg-label-primary rounded">
                            <i class="fas fa-warehouse fs-2"></i>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Aset Stok</span>
                <h3 class="card-title mb-2">Rp {{ number_format($totalAssets, 0, ',', '.') }}</h3>
                <small class="text-muted">Nilai total stok barang</small>
            </div>
        </div>
    </div>

    <!-- Keuntungan Hari Ini -->
    <div class="col-lg-4 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <div class="avatar-initial bg-label-success rounded">
                            <i class="fas fa-hand-holding-usd fs-2"></i>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Keuntungan Hari Ini</span>
                <h3 class="card-title text-success mb-2">Rp {{ number_format($todayProfit, 0, ',', '.') }}</h3>
                <small class="text-muted">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</small>
            </div>
        </div>
    </div>

    <!-- Total Transaksi Hari Ini -->
    <div class="col-lg-4 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <div class="avatar-initial bg-label-info rounded">
                            <i class="fas fa-cash-register fs-2"></i>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Transaksi Hari Ini</span>
                <h3 class="card-title text-info mb-2">{{ $todayTransactions }}</h3>
                <small class="text-muted">Total transaksi penjualan</small>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Alerts -->
@if($lowStockCount > 0 || $outOfStockCount > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-warning alert-dismissible d-flex align-items-center" role="alert" style="border-left: 4px solid #ff9800;">
            <i class="fas fa-exclamation-triangle fs-4 me-2"></i>
            <div class="flex-grow-1">
                <strong>⚠️ Peringatan Stok!</strong>
                <span class="ms-2">
                    @if($lowStockCount > 0)
                        Ada <strong>{{ $lowStockCount }}</strong> produk dengan stok menipis (≤10).
                    @endif
                    @if($outOfStockCount > 0)
                        <span class="text-danger"><strong>{{ $outOfStockCount }}</strong> produk habis!</span>
                    @endif
                </span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-label-warning d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-exclamation-circle me-1"></i> Produk Stok Menipis</h5>
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-boxes me-1"></i> Kelola Produk
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Stok Tersisa</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockProducts as $product)
                            <tr>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>
                                    <span class="badge bg-label-{{ $product->stock == 0 ? 'danger' : 'warning' }}">
                                        {{ $product->stock }} pcs
                                    </span>
                                </td>
                                <td>
                                    @if($product->stock == 0)
                                        <span class="badge bg-danger">HABIS</span>
                                    @elseif($product->stock <= 5)
                                        <span class="badge bg-warning">SANGAT RENDAH</span>
                                    @else
                                        <span class="badge bg-warning">RENDAH</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('stock.in') }}" class="btn btn-xs btn-primary">
                                        <i class="fas fa-plus-circle"></i> Restock
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif


<!-- Grafik Omset 7 Hari Terakhir -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Omset 7 Hari Terakhir</h5>
                    <small class="text-muted">Grafik penjualan mingguan</small>
                </div>
            </div>
            <div class="card-body">
                <div id="revenueChart"></div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('transactions.create') }}" class="btn btn-primary w-100">
                            <i class="bx bx-cart me-1"></i> Transaksi Baru
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary w-100">
                            <i class="bx bx-box me-1"></i> Lihat Produk
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('stock.in') }}" class="btn btn-outline-success w-100">
                            <i class="bx bx-package me-1"></i> Barang Masuk
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-info w-100">
                            <i class="bx bx-line-chart me-1"></i> Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
@endpush

@push('scripts')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartData = @json($last7Days);
    
    const revenueChartConfig = {
        series: [{
            name: 'Omset',
            data: chartData.map(d => d.revenue)
        }],
        chart: {
            height: 350,
            type: 'bar',
            toolbar: {
                show: false
            }
        },
        plotOptions: {
            bar: {
                borderRadius: 8,
                dataLabels: {
                    position: 'top'
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function (val) {
                return 'Rp ' + val.toLocaleString('id-ID');
            },
            offsetY: -20,
            style: {
                fontSize: '12px',
                colors: ["#304758"]
            }
        },
        xaxis: {
            categories: chartData.map(d => d.date),
            position: 'bottom',
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            },
            crosshairs: {
                fill: {
                    type: 'gradient',
                    gradient: {
                        colorFrom: '#D8E3F0',
                        colorTo: '#BED1E6',
                        stops: [0, 100],
                        opacityFrom: 0.4,
                        opacityTo: 0.5,
                    }
                }
            },
            tooltip: {
                enabled: true,
            }
        },
        yaxis: {
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false,
            },
            labels: {
                show: true,
                formatter: function (val) {
                    return 'Rp ' + val.toLocaleString('id-ID');
                }
            }
        },
        colors: ['#696cff'],
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return 'Rp ' + val.toLocaleString('id-ID');
                }
            }
        }
    };

    if (typeof ApexCharts !== 'undefined') {
        const revenueChart = new ApexCharts(document.querySelector("#revenueChart"), revenueChartConfig);
        revenueChart.render();
    }
});
</script>
@endpush
