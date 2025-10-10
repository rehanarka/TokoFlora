<div class="bg-white p-4 mx-4 rounded shadow mt-20 ">
    <div class="flex justify-between">
        <h1 class="mt-2 text-2xl font-bold font-playfair">Edit Product</h1>
    <div class="relative flex flex-col w-64">
        <div class="flex gap-2 items-center mt-auto">
            <input type="text" autocomplete="off" id="nama_product"
                wire:model="keyword" wire:keydown.enter="search"
                placeholder="Cari nama produk..." 
                class="border rounded p-2 w-full" />
            <button wire:click="search"
                class="bg-blue-500 text-white px-4 py-2 rounded">
                Cari
            </button>
        </div>
        <ul id="suggestions" class="absolute top-[100%] mt-1 z-20 w-full text-sm text-gray-700 bg-white rounded shadow max-h-40 overflow-y-auto hidden"></ul>
    </div>
    </div>

    <div class="overflow-y-auto max-h-[300px] border rounded mt-4">
        <table class="w-full table-auto text-sm">
            <thead class="sticky top-0 z-10 shadow bg-white">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Stok Kemasan</th>
                    <th class="px-4 py-2">Stok Pcs</th>
                    <th class="px-4 py-2">Isi Per Kardus</th>
                    <th class="px-4 py-2">Harga Beli Kemasan</th>
                    <th class="px-4 py-2">Harga Kemasan</th>
                    <th class="px-4 py-2">Harga Satuan</th>
                    <th class="px-4 py-2">Harga Grosir</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                    <tr class="border-t hover:bg-gray-100 text-center">
                        <td class="px-4 py-2">{{ $p->id_product }}</td>
                        <td class="px-4 py-2">{{ $p->nama_product }}</td>
                        <td class="px-4 py-2">{{ $p->stok_kardus }}</td>
                        <td class="px-4 py-2">{{ $p->isi_saat_ini }}</td>
                        <td class="px-4 py-2">{{ $p->isi_per_kardus }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($p->harga_kardus, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($p->harga_satuan, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($p->harga_grosir, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">
                            <button wire:click="selectProduct({{ $p->id_product }})"
                                class="text-blue-500 hover:underline">Pilih</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-2 text-center text-gray-500">Tidak ada produk ditemukan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($product)
        <div class="mt-8">
            <h3 class="text-lg font-semibold mb-2">Pilih Aksi untuk: <span class="text-blue-600">{{ $product->nama_product }}</span></h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-2">
            @foreach([
                'nama_product' => 'Nama Produk',
                'stok_kardus' => 'Stok Kemasan',
                'isi_saat_ini' => 'Stok Pcs',
                'isi_per_kardus' => 'Isi Per Kardus',
                'harga_beli' => 'Harga Beli Kemasan',
                'harga_kardus' => 'Harga Kemasan',
                'harga_satuan' => 'Harga Satuan',
                'harga_grosir' => 'Harga Grosir',
                'harga_beli' => 'Harga Beli',
                '__hapus__' => 'Hapus Produk',
            ] as $field => $label)
                @if($field === '__hapus__')
                    <button wire:click="konfirmasiHapus"
                        class="bg-blue-200 hover:bg-blue-400 hover:scale-110 transition duration-100 active:scale-75 p-3 rounded text-center">
                        {{ $label }}
                    </button>
                @else
                    <button wire:click="selectField('{{ $field }}')" 
                        class="bg-blue-200 hover:bg-blue-400 hover:scale-110 transition duration-100 active:scale-75 p-3 rounded text-center">
                        Edit {{ $label }}
                    </button>
                @endif
            @endforeach
            </div>
        </div>

        @if($selectedField)
            <div class="mt-4">
                <label class="block font-medium mb-1">
                    Edit {{ ucwords(str_replace('_', ' ', $selectedField)) }}
                </label>
                <input type="{{ is_numeric($newValue) ? 'number' : 'text' }}"
                    wire:model="newValue"
                    placeholder="Masukkan {{ ucwords(str_replace('_', ' ', $selectedField)) }} baru..."
                    class="border rounded p-2 w-full mb-2" />
                <button wire:click="updateProduct"
                    class="bg-green-500 hover:scale-110 active:scale-50 transition duration-75 text-white px-4 py-2 rounded">
                    Simpan Perubahan
                </button>
            </div>
        @endif
        @error('newValue')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
        @if(session()->has('message'))
            <div class="mt-2 text-green-600 font-bold">
                {{ session('message') }}
            </div>
        @endif
    @endif
    <script>
const input = document.getElementById('nama_product');
const suggestions = document.getElementById('suggestions');

input.addEventListener('input', function () {
  const query = this.value.trim();

  if (query.length < 1) {
    suggestions.innerHTML = '';
    suggestions.classList.add('hidden');
    return;
  }

  fetch(`/products/search?q=${query}`)
    .then(response => response.json())
    .then(data => {
      suggestions.innerHTML = '';

      if (!data || data.length === 0) {
        suggestions.classList.add('hidden');
        return;
      }

      data.forEach(product => {
        const li = document.createElement('li');
        li.textContent = product;
        li.className = 'cursor-pointer px-2 py-1 hover:bg-gray-200';
        li.addEventListener('click', () => {
          input.value = product;
          suggestions.innerHTML = '';
          suggestions.classList.add('hidden');
        });
        suggestions.appendChild(li);
      });

      suggestions.classList.remove('hidden');
    })
    .catch(() => {
      suggestions.classList.add('hidden');
    });
});


    </script>
    <div class="flex place-content-center mt-9">
        <a href="{{ route('dashboard') }}" class="bg-blue-500 text-white px-4 py-2 hover:scale-125 active:scale-50 transition duration-100 hover:bg-blue-950 rounded-2xl">KEMBALI</a>
    </div>
@if($confirmingDelete)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded shadow-md w-80">
            <p class="text-lg font-semibold mb-4 text-center">
                Yakin ingin menghapus produk <span class="text-red-600">{{ $product->nama_product }}</span>?
            </p>
            <div class="flex justify-center gap-3">
                <button wire:click="$set('confirmingDelete', false)"
                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</button>
                <button wire:click="hapusProduk"
                    class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Hapus</button>
            </div>
        </div>
    </div>
@endif

</div>