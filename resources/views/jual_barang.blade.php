@extends('layouts.app')

@section('title', 'Jual Barang - Toko Flora')
@section('page_title', 'Jual Barang')

@section('content')
    <div class="space-y-6">
        <div>
            <p class="eyebrow">Point of sale</p>
            <h2 class="page-heading">Input Penjualan</h2>
            <p class="page-subtitle">Pilih mode jual, masukkan produk, lalu cek keranjang sebelum print.</p>
        </div>

        <div class="grid gap-5 xl:grid-cols-3">
            @include('partials.sale-card', [
                'title' => 'Jual Satuan',
                'caption' => 'Untuk penjualan per pcs.',
                'route' => route('jual.proses'),
                'productName' => 'nama_product',
                'productId' => 'sale_satuan_product',
                'suggestionsId' => 'suggestions-satuan',
                'qtyName' => 'jumlah',
                'qtyLabel' => 'Jumlah Satuan',
                'successKey' => 'success_satuan',
                'errorBag' => 'satuan',
                'accent' => 'emerald'
            ])

            @include('partials.sale-card', [
                'title' => 'Jual Kemasan',
                'caption' => 'Untuk kardus, pack, slop, dan kemasan utuh.',
                'route' => route('jual.kemasan'),
                'productName' => 'nama_product_kemasan',
                'productId' => 'sale_kemasan_product',
                'suggestionsId' => 'suggestions-kemasan',
                'qtyName' => 'jumlah_kemasan',
                'qtyLabel' => 'Jumlah Kemasan',
                'successKey' => 'success_kemasan',
                'errorBag' => 'kemasan',
                'accent' => 'amber'
            ])

            @include('partials.sale-card', [
                'title' => 'Jual Grosir',
                'caption' => 'Untuk harga ecer grosir.',
                'route' => route('jual.grosir'),
                'productName' => 'nama_product_grosir',
                'productId' => 'sale_grosir_product',
                'suggestionsId' => 'suggestions-grosir',
                'qtyName' => 'jumlah_grosir',
                'qtyLabel' => 'Jumlah Grosir',
                'successKey' => 'success_grosir',
                'errorBag' => 'grosir',
                'accent' => 'slate'
            ])
        </div>

        <div class="panel">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="eyebrow">Keranjang aktif</p>
                    <h3 class="panel-title">Item Siap Checkout</h3>
                </div>
                <button type="button" data-cart-toggle class="btn-primary">Buka Keranjang</button>
            </div>
        </div>
    </div>
@endsection
