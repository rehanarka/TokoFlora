@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Toko Flora')
@section('page_title', 'Riwayat Transaksi')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <p class="eyebrow">Rekap pembayaran</p>
                <h2 class="page-heading">Riwayat Transaksi</h2>
                <p class="page-subtitle">Filter tanggal dan lihat total pendapatan per periode.</p>
            </div>
            <form action="{{ route('riwayat_transaksi') }}" method="GET" class="grid gap-3 sm:grid-cols-[1fr_1fr_auto]">
                <label>
                    <span class="form-label">Dari</span>
                    <input type="date" name="from" value="{{ request('from') }}" class="form-input">
                </label>
                <label>
                    <span class="form-label">Sampai</span>
                    <input type="date" name="to" value="{{ request('to') }}" class="form-input">
                </label>
                <button type="submit" class="btn-primary self-end">Filter</button>
            </form>
        </div>

        <section class="grid gap-4 md:grid-cols-3">
            <div class="metric-card">
                <p class="metric-label">Pendapatan Harian</p>
                <p class="metric-value">Rp {{ number_format($totalHariIni, 0, ',', '.') }}</p>
            </div>
            <div class="metric-card">
                <p class="metric-label">Pendapatan Bulanan</p>
                <p class="metric-value">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</p>
            </div>
            <div class="metric-card">
                <p class="metric-label">Pendapatan Tahunan</p>
                <p class="metric-value">Rp {{ number_format($totalTahunIni, 0, ',', '.') }}</p>
            </div>
        </section>

        <div class="panel p-0">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Jenis</th>
                            <th>Keuntungan</th>
                            <th>Waktu Transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $t)
                            <tr>
                                <td>{{ $t->id_transaksi }}</td>
                                <td class="font-semibold text-slate-950">{{ optional($t->product)->nama_product ?? 'Produk terhapus' }}</td>
                                <td>{{ $t->jumlah }}</td>
                                <td><span class="badge">{{ $t->jenis }}</span></td>
                                <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->created_at)->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-500">Belum ada transaksi untuk periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
