@extends('layouts.app')

@section('title', 'Stok Produk - Toko Flora')
@section('page_title', 'Stok Produk')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <p class="eyebrow">Inventory</p>
                <h2 class="page-heading">Daftar Produk</h2>
                <p class="page-subtitle">Cari produk, cek stok, dan pantau margin jual.</p>
            </div>
            <form method="GET" action="{{ route('product.show') }}" class="grid gap-3 sm:grid-cols-[minmax(240px,1fr)_auto_auto]">
                <div class="relative">
                    <input type="text" name="search" autocomplete="off" id="nama_product" data-autocomplete="#suggestions-stock" value="{{ request('search') }}" class="form-input" placeholder="Cari nama produk">
                    <div id="suggestions-stock" class="autocomplete-panel hidden"></div>
                </div>
                <button type="submit" class="btn-secondary">Cari</button>
                <button type="submit" name="sort" value="stok_terkecil" class="btn-primary">Stok Terkecil</button>
            </form>
        </div>

        <div class="panel p-0">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Produk</th>
                            <th>Stok Kemasan</th>
                            <th>Stok Saat Ini</th>
                            <th>Harga Beli</th>
                            <th>Harga Kemasan</th>
                            <th>Harga Ecer</th>
                            <th>Harga Grosir</th>
                            <th>Untung Kemasan</th>
                            <th>Untung Ecer</th>
                            <th>Untung Grosir</th>
                            <th>Ditambahkan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $t)
                            <tr>
                                <td>{{ $t->id_product }}</td>
                                <td class="font-semibold text-slate-950">{{ $t->nama_product }}</td>
                                <td>{{ $t->stok_kardus }}</td>
                                <td>{{ $t->isi_saat_ini }}</td>
                                <td>Rp {{ number_format($t->harga_beli, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($t->harga_kardus, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($t->harga_satuan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($t->harga_grosir, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($t->keuntungan_perkardus, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($t->keuntungan_satuan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($t->keuntungan_grosir, 0, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->created_at)->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="py-10 text-center text-slate-500">Produk tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
