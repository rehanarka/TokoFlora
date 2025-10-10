<div id="cartModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
  <div class="bg-white p-4 rounded w-full max-w-md relative">
    <button onclick="toggleCart()" class="absolute top-2 right-2 text-xl text-black">✖</button>
    <h2 class="text-lg font-bold mb-4">Keranjang</h2>

    @php $carts = \App\Models\Cart::with('product')->get(); @endphp

    @if($carts->isEmpty())
      <p class="text-center text-gray-500">Keranjang kosong</p>
    @else
      <div class="max-h-64 overflow-y-auto">
        @php $grand_total = 0; @endphp
        @foreach($carts as $cart)
          @php $grand_total += $cart->total_harga; @endphp
          <div class="border-b py-2 flex justify-between items-start text-sm">
            <div>
              <p class="font-semibold">{{ $cart->product->nama_product }} ({{ ucfirst($cart->jenis) }})</p>
              <p class="text-gray-600">Jumlah: {{ $cart->jumlah }}</p>
              <p class="text-gray-600">Total: Rp {{ number_format($cart->total_harga, 0, ',', '.') }}</p>
            </div>
            <form action="{{ route('cart.destroy', $cart->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus item ini?')">
              @csrf
              @method('DELETE')
              <button class="text-red-600 hover:underline text-xs">Hapus</button>
            </form>
          </div>
        @endforeach
      </div>

      <div class="text-right font-bold mt-3">
        Total Semua: Rp {{ number_format($grand_total, 0, ',', '.') }}
      </div>

      <form action="{{ route('cart.checkout_print') }}" method="POST" class="mt-4 text-right">
        @csrf
        <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Simpan & Print</button>
      </form>
    @endif
  </div>
</div>
