@extends('layouts.app')

@section('title', 'Dashboard - Toko Flora')
@section('page_title', 'Dashboard')

@section('content')
    <section class="mb-6 overflow-hidden rounded-lg bg-emerald-950 text-white shadow-sm">
        <div class="grid gap-6 p-6 lg:grid-cols-[1.35fr_0.65fr] lg:p-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-200">Ringkasan toko</p>
                <h2 class="mt-3 font-playfair text-4xl font-bold leading-tight">Selamat datang di Toko Flora</h2>
                <p class="mt-3 max-w-2xl text-emerald-50">Pantau penjualan, stok, dan transaksi terbaru dari satu dashboard yang lebih bersih.</p>
            </div>
            <div class="rounded-lg border border-white/10 bg-white/10 p-4">
                <p class="text-sm text-emerald-100">Pendapatan hari ini</p>
                <p class="mt-2 text-3xl font-extrabold">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-emerald-100">{{ $transaksiHariIni }} transaksi tercatat</p>
            </div>
        </div>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="metric-card">
            <p class="metric-label">Transaksi Hari Ini</p>
            <p class="metric-value">{{ $transaksiHariIni }}</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Pendapatan Hari Ini</p>
            <p class="metric-value">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Total Produk</p>
            <p class="metric-value">{{ $totalProduct }}</p>
        </div>
        <div class="metric-card border-amber-200 bg-amber-50">
            <p class="metric-label text-amber-800">Stok Kemasan &lt; 5</p>
            <p class="metric-value text-amber-900">{{ $stokSedikit }}</p>
        </div>
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <p class="eyebrow">7 hari terakhir</p>
                    <h3 class="panel-title">Penjualan Per Hari</h3>
                </div>
            </div>
            <div class="h-80">
                <canvas id="lineChart"></canvas>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div>
                    <p class="eyebrow">Produk teratas</p>
                    <h3 class="panel-title">Barang Terjual</h3>
                </div>
            </div>
            <div class="h-80">
                <canvas id="donutChart"></canvas>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartGridColor = 'rgba(15, 23, 42, 0.08)';
    new Chart(document.getElementById('lineChart'), {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                data: @json($values),
                borderColor: '#047857',
                backgroundColor: 'rgba(4, 120, 87, 0.12)',
                borderWidth: 3,
                fill: true,
                tension: 0.38,
                pointRadius: 4,
                pointBackgroundColor: '#047857'
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: chartGridColor } }
            }
        }
    });

    new Chart(document.getElementById('donutChart'), {
        type: 'doughnut',
        data: {
            labels: @json($donutLabels),
            datasets: [{
                data: @json($donutValues),
                backgroundColor: ['#047857', '#f59e0b', '#0f766e', '#334155', '#be123c'],
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } }
        }
    });
</script>
@endpush
