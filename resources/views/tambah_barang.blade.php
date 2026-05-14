@extends('layouts.app')

@section('title', 'Tambah Barang - Toko Flora')
@section('page_title', 'Tambah Barang')

@section('content')
    <div class="mx-auto max-w-5xl">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Produk baru atau restock</p>
                <h2 class="page-heading">Tambah Barang</h2>
                <p class="page-subtitle">Masukkan stok, isi kemasan, dan harga jual produk dengan rapi.</p>
            </div>
            <a href="{{ route('product.show') }}" class="btn-secondary">Lihat Stok</a>
        </div>

        <div class="panel">
            <form method="post" autocomplete="off" action="{{ route('product.store') }}" class="space-y-6">
                @csrf

                @if (session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @elseif ($errors->any())
                    <div class="alert-error">{{ $errors->first() }}</div>
                @endif

                <div class="grid gap-4 md:grid-cols-2">
                    <label class="block md:col-span-2">
                        <span class="form-label">Nama Barang</span>
                        <div class="relative">
                            <input type="text" required name="nama_product" id="product_name" data-autocomplete="#suggestions-product" class="form-input capitalize" placeholder="Contoh: Gula Pasir">
                            <div id="suggestions-product" class="autocomplete-panel hidden"></div>
                        </div>
                    </label>

                    <label class="block">
                        <span class="form-label">Menerima Eceran</span>
                        <select id="eceran" name="menerima_eceran" class="form-input">
                            <option value="1">Menerima Eceran</option>
                            <option value="0">Tidak Menerima Eceran</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="form-label">Jumlah Kemasan</span>
                        <input type="text" required inputmode="numeric" name="stok_kardus" class="form-input" placeholder="Kardus, slop, atau pack">
                    </label>

                    <label class="block">
                        <span class="form-label">Isi Per Kemasan</span>
                        <input type="text" required inputmode="numeric" name="isi_per_kardus" class="form-input" placeholder="Jumlah pcs dalam satu kemasan">
                    </label>

                    <label class="block">
                        <span class="form-label">Isi Saat Ini</span>
                        <input type="text" required inputmode="numeric" name="isi_saat_ini" class="form-input" placeholder="Pcs yang sedang terbuka">
                    </label>

                    <label class="block">
                        <span class="form-label">Harga Beli Kemasan</span>
                        <input type="text" required inputmode="numeric" name="harga_beli" class="form-input" placeholder="Contoh: 120000">
                    </label>

                    <label class="block">
                        <span class="form-label">Harga Jual Kemasan</span>
                        <input type="text" required inputmode="numeric" name="harga_kardus" class="form-input" placeholder="Contoh: 130000">
                    </label>

                    <label class="block">
                        <span class="form-label">Harga Ecer</span>
                        <input type="text" required inputmode="numeric" name="harga_satuan" class="form-input" placeholder="Contoh: 7000">
                    </label>

                    <label class="block">
                        <span class="form-label">Harga Ecer Grosir</span>
                        <input type="text" required inputmode="numeric" name="harga_grosir" class="form-input" placeholder="Contoh: 6500">
                    </label>
                </div>

                <div id="form-error" class="alert-error hidden"></div>

                <div class="flex flex-col-reverse gap-3 border-t border-stone-200 pt-5 sm:flex-row sm:justify-between">
                    <a href="{{ route('dashboard') }}" class="btn-secondary text-center">Kembali</a>
                    <button type="submit" class="btn-primary">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const eceranSelect = document.getElementById('eceran');
        const stokKardusInput = document.querySelector('input[name="stok_kardus"]');
        const isiPerKardusInput = document.querySelector('input[name="isi_per_kardus"]');
        const hargaKardus = document.querySelector('input[name="harga_kardus"]');
        const form = document.querySelector('form');
        const errorDiv = document.getElementById('form-error');

        eceranSelect.addEventListener('change', () => {
            const disableEceran = eceranSelect.value === '0';
            [stokKardusInput, isiPerKardusInput, hargaKardus].forEach((input) => {
                if (disableEceran) input.value = '0';
                else if (input.value === '0') input.value = '';
            });
        });

        form.addEventListener('submit', (event) => {
            const menerimaEceran = eceranSelect.value === '1';
            const isiPerKardus = parseInt(isiPerKardusInput.value, 10);
            if (menerimaEceran && (Number.isNaN(isiPerKardus) || isiPerKardus <= 0)) {
                event.preventDefault();
                errorDiv.textContent = 'Jika menerima eceran, isi per kemasan tidak boleh 0.';
                errorDiv.classList.remove('hidden');
            }
        });
    });
</script>
@endpush
