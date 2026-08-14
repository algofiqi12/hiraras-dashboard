@extends('layouts.app')

@section('title', 'Dashboard — Hirara\'s Coffee')
@section('page_title', 'Dashboard Operasional Roastery')

@section('content')
<div class="row g-4">
    <!-- Header Banner Card -->
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 fs-8"><i class="fa-solid fa-circle me-1 text-success fs-9"></i>SYSTEM ACTIVE</span>
                        <span class="text-dim fs-8 font-mono">NODE: ROASTERY-POS-01</span>
                    </div>
                    <h3 class="fw-bold text-amber-glow m-0">Halo, {{ auth()->user()->name }} 👋</h3>
                    <p class="text-dim fs-6 mt-1 mb-0">Panel kontrol operasional Hirara's Coffee. Anda masuk sebagai <strong class="text-main text-capitalize">{{ auth()->user()->role }}</strong>.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('kasir.index') }}" class="btn btn-amber py-2 px-3 fw-bold">
                        <i class="fa-solid fa-cash-register me-2"></i> Buka Kasir POS
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 KPI Metric Cards (Aligned Industrial Grid) -->
    <div class="col-xl-3 col-md-6">
        <div class="metric-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-dim fs-8 text-uppercase font-mono fw-bold">Penjualan Hari Ini</span>
                    <h3 class="fw-bold text-amber-glow font-mono mt-2 mb-0">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</h3>
                </div>
                <div class="metric-icon-box">
                    <i class="fa-solid fa-sack-dollar text-amber-glow fa-lg"></i>
                </div>
            </div>
            <div class="metric-footer">
                <i class="fa-solid fa-circle-check text-success me-1"></i>
                <span>{{ $transaksiHariIni }} Transaksi Berhasil</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="metric-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-dim fs-8 text-uppercase font-mono fw-bold">Katalog Produk</span>
                    <h3 class="fw-bold text-main font-mono mt-2 mb-0">{{ $produkCount }} <span class="fs-7 text-dim fw-normal">Item</span></h3>
                </div>
                <div class="metric-icon-box">
                    <i class="fa-solid fa-mug-hot text-amber-glow fa-lg"></i>
                </div>
            </div>
            <div class="metric-footer">
                <i class="fa-solid fa-layer-group text-info me-1"></i>
                <span>{{ $kategoriCount }} Kategori Terdaftar</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="metric-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-dim fs-8 text-uppercase font-mono fw-bold">Alert Stok Rendah</span>
                    <h3 class="fw-bold {{ $stokRendahCount > 0 ? 'text-danger' : 'text-main' }} font-mono mt-2 mb-0">{{ $stokRendahCount }} <span class="fs-7 text-dim fw-normal">Menu</span></h3>
                </div>
                <div class="metric-icon-box">
                    <i class="fa-solid fa-triangle-exclamation text-rose-accent fa-lg"></i>
                </div>
            </div>
            <div class="metric-footer">
                <i class="fa-solid fa-boxes-stacked text-warning me-1"></i>
                <span>Stok <= 10 item</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="metric-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-dim fs-8 text-uppercase font-mono fw-bold">Pengguna / Kasir</span>
                    <h3 class="fw-bold text-main font-mono mt-2 mb-0">{{ $userCount }} <span class="fs-7 text-dim fw-normal">User</span></h3>
                </div>
                <div class="metric-icon-box">
                    <i class="fa-solid fa-users text-teal-glow fa-lg"></i>
                </div>
            </div>
            <div class="metric-footer">
                <i class="fa-solid fa-shield-halved text-teal-accent me-1"></i>
                <span>Hak Akses Terverifikasi</span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="col-lg-8">
        <div class="glass-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary border-opacity-25 pb-3">
                <div>
                    <h5 class="fw-bold text-main m-0"><i class="fa-solid fa-chart-line me-2 text-amber-glow"></i>Tren Penjualan 7 Hari Terakhir</h5>
                    <small class="text-dim fs-8 font-mono">Grafik akumulasi pendapatan harian (Rp)</small>
                </div>
                <span class="badge bg-dark border border-secondary border-opacity-50 text-amber-glow font-mono">ANALYTICS</span>
            </div>
            <div style="position: relative; height: 280px; width: 100%;">
                <canvas id="salesTrendChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="glass-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary border-opacity-25 pb-3">
                <div>
                    <h5 class="fw-bold text-main m-0"><i class="fa-solid fa-chart-pie me-2 text-teal-glow"></i>Produk Per Kategori</h5>
                    <small class="text-dim fs-8 font-mono">Proporsi menu terdaftar</small>
                </div>
            </div>
            <div style="position: relative; height: 240px; width: 100%;" class="d-flex align-items-center justify-content-center">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Menu Shortcut & Produk Feed Card -->
    <div class="col-lg-4">
        <div class="glass-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary border-opacity-25 pb-2">
                <h6 class="fw-bold text-amber-glow m-0"><i class="fa-solid fa-boxes-stacked me-2"></i>Produk Terbaru</h6>
                <a href="{{ route('produk.index') }}" class="text-dim fs-8 text-decoration-none font-mono">Lihat <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table table-glass align-middle m-0 fs-7">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th class="text-end">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produkTerbaru as $p)
                        <tr>
                            <td class="fw-bold text-main">{{ $p->nama_produk }}</td>
                            <td class="text-end font-mono">
                                <span class="badge {{ $p->stok <= 10 ? 'bg-danger text-white' : 'bg-secondary bg-opacity-25 text-main' }}">{{ $p->stok }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center text-dim py-3">Belum ada data produk</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Peringatan Stok Rendah Card -->
    <div class="col-lg-4">
        <div class="glass-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary border-opacity-25 pb-2">
                <h6 class="fw-bold text-rose-accent m-0"><i class="fa-solid fa-triangle-exclamation me-2"></i>Stok Rendah Alert</h6>
                <span class="badge bg-danger bg-opacity-25 text-rose-accent border border-danger border-opacity-25 fs-8">KRITIS</span>
            </div>
            <div class="table-responsive">
                <table class="table table-glass align-middle m-0 fs-7">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th class="text-end">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stokRendahList as $p)
                        <tr>
                            <td class="fw-bold text-main">{{ $p->nama_produk }}</td>
                            <td class="text-end font-mono text-rose-accent fw-bold">{{ $p->stok }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center text-success py-3"><i class="fa-solid fa-circle-check me-1"></i> Semua stok aman</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="glass-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary border-opacity-25 pb-2">
                <h6 class="fw-bold text-amber-glow m-0"><i class="fa-solid fa-bolt me-2"></i>Pintasan Cepat</h6>
                <span class="text-dim fs-8 font-mono">SHORTCUTS</span>
            </div>
            <div class="row g-3">
                <div class="col-12">
                    <a href="{{ route('kasir.index') }}" class="glass-card p-3 d-flex align-items-center gap-3 text-decoration-none border border-amber-primary">
                        <div class="bg-amber-primary text-dark rounded-2 p-2.5">
                            <i class="fa-solid fa-cash-register fa-xl text-dark"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-main m-0" style="font-size: 0.9rem;">Kasir POS</h6>
                            <small class="text-dim fs-8">Proses transaksi</small>
                        </div>
                    </a>
                </div>
                @if(auth()->user()->role === 'admin')
                <div class="col-12">
                    <a href="{{ route('produk.index') }}" class="glass-card p-3 d-flex align-items-center gap-3 text-decoration-none">
                        <div class="bg-dark border border-secondary p-2.5 rounded-2 text-amber-glow">
                            <i class="fa-solid fa-box-open fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-main m-0" style="font-size: 0.9rem;">Kelola Produk</h6>
                            <small class="text-dim fs-8">Katalog & Stok</small>
                        </div>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Fetch Chart Data
    $.get("{{ route('dashboard.chart') }}", function(response) {
        if (response.success) {
            const data = response.data;
            
            // Line Chart Penjualan
            const ctxSales = document.getElementById('salesTrendChart').getContext('2d');
            new Chart(ctxSales, {
                type: 'line',
                data: {
                    labels: data.sales_chart.labels,
                    datasets: [{
                        label: 'Total Penjualan (Rp)',
                        data: data.sales_chart.totals,
                        borderColor: '#D97736',
                        backgroundColor: 'rgba(217, 119, 54, 0.15)',
                        borderWidth: 3,
                        pointBackgroundColor: '#F5E5C9',
                        pointBorderColor: '#D97736',
                        pointRadius: 5,
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ' Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: 'rgba(56, 42, 32, 0.3)' },
                            ticks: { color: '#B8A89A', font: { family: 'JetBrains Mono' } }
                        },
                        y: {
                            grid: { color: 'rgba(56, 42, 32, 0.3)' },
                            ticks: { 
                                color: '#B8A89A', 
                                font: { family: 'JetBrains Mono' },
                                callback: function(val) {
                                    return 'Rp ' + (val / 1000) + 'k';
                                }
                            }
                        }
                    }
                }
            });

            // Doughnut Chart Kategori
            const ctxCat = document.getElementById('categoryChart').getContext('2d');
            new Chart(ctxCat, {
                type: 'doughnut',
                data: {
                    labels: data.category_chart.labels,
                    datasets: [{
                        data: data.category_chart.counts,
                        backgroundColor: ['#D97736', '#2A9D8F', '#B93829', '#E76F51', '#F4A261'],
                        borderColor: '#14100C',
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#F4EBE1',
                                font: { family: 'Plus Jakarta Sans', size: 11 },
                                boxWidth: 12
                            }
                        }
                    }
                }
            });
        }
    });
});
</script>
@endpush
@endsection
