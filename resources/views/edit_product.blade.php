@extends('layouts.app')

@section('title', 'Edit Produk - Toko Flora')
@section('page_title', 'Edit Produk')

@section('content')
    <div class="space-y-6">
        <div>
            <p class="eyebrow">Maintenance produk</p>
            <h2 class="page-heading">Edit Produk</h2>
            <p class="page-subtitle">Cari produk, pilih field, lalu simpan perubahan stok atau harga.</p>
        </div>

        <livewire:edit-produk />
    </div>
@endsection
