<div class="panel">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="eyebrow">Data produk</p>
            <h3 class="panel-title">Pilih Produk</h3>
        </div>
        <div class="relative w-full lg:max-w-md">
            <label class="form-label">Cari nama produk</label>
            <div class="flex gap-2">
                <input type="text" autocomplete="off" id="nama_product" wire:model="keyword" wire:keydown.enter="search" data-autocomplete="#suggestions-edit" placeholder="Cari nama produk" class="form-input">
                <button wire:click="search" class="btn-primary">Cari</button>
            </div>
            <div id="suggestions-edit" class="autocomplete-panel hidden"></div>
        </div>
    </div>

    <div class="mt-5 table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Stok Kemasan</th>
                    <th>Stok Pcs</th>
                    <th>Isi Per Kemasan</th>
                    <th>Harga Beli</th>
                    <th>Harga Kemasan</th>
                    <th>Harga Satuan</th>
                    <th>Harga Grosir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                    <tr>
                        <td>{{ $p->id_product }}</td>
                        <td class="font-semibold text-slate-950">{{ $p->nama_product }}</td>
                        <td>{{ $p->stok_kardus }}</td>
                        <td>{{ $p->isi_saat_ini }}</td>
                        <td>{{ $p->isi_per_kardus }}</td>
                        <td>Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($p->harga_kardus, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($p->harga_satuan, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($p->harga_grosir, 0, ',', '.') }}</td>
                        <td>
                            <button wire:click="selectProduct({{ $p->id_product }})" class="btn-secondary py-2">Pilih</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="py-10 text-center text-slate-500">Tidak ada produk ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($product)
        <div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 p-5">
            <p class="text-sm font-semibold text-emerald-800">Produk dipilih</p>
            <h3 class="mt-1 text-xl font-extrabold text-emerald-950">{{ $product->nama_product }}</h3>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach([
                    'nama_product' => 'Nama Produk',
                    'stok_kardus' => 'Stok Kemasan',
                    'isi_saat_ini' => 'Stok Pcs',
                    'isi_per_kardus' => 'Isi Per Kemasan',
                    'harga_beli' => 'Harga Beli',
                    'harga_kardus' => 'Harga Kemasan',
                    'harga_satuan' => 'Harga Satuan',
                    'harga_grosir' => 'Harga Grosir',
                    '__hapus__' => 'Hapus Produk',
                ] as $field => $label)
                    @if($field === '__hapus__')
                        <button wire:click="konfirmasiHapus" class="rounded-lg border border-red-200 bg-white px-3 py-3 text-sm font-bold text-red-700 hover:bg-red-50">{{ $label }}</button>
                    @else
                        <button wire:click="selectField('{{ $field }}')" class="rounded-lg border border-emerald-200 bg-white px-3 py-3 text-sm font-bold text-emerald-900 hover:bg-emerald-100">Edit {{ $label }}</button>
                    @endif
                @endforeach
            </div>
        </div>

        @if($selectedField)
            <div class="mt-5 rounded-lg border border-stone-200 bg-stone-50 p-5">
                <label class="block">
                    <span class="form-label">Nilai baru untuk {{ ucwords(str_replace('_', ' ', $selectedField)) }}</span>
                    <input type="{{ is_numeric($newValue) ? 'number' : 'text' }}" wire:model="newValue" class="form-input mt-1" placeholder="Masukkan nilai baru">
                </label>
                <button wire:click="updateProduct" class="btn-primary mt-4">Simpan Perubahan</button>
            </div>
        @endif

        @error('newValue')
            <p class="mt-3 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror

        @if(session()->has('message'))
            <div class="alert-success mt-4">{{ session('message') }}</div>
        @endif
    @endif

    @if($confirmingDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 p-4">
            <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-2xl">
                <h2 class="text-xl font-bold text-slate-950">Hapus produk?</h2>
                <p class="mt-2 text-sm text-slate-500">Produk <span class="font-bold text-red-700">{{ $product->nama_product }}</span> akan dihapus dari daftar.</p>
                <div class="mt-5 flex justify-end gap-3">
                    <button wire:click="$set('confirmingDelete', false)" class="btn-secondary">Batal</button>
                    <button wire:click="hapusProduk" class="btn-danger">Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
