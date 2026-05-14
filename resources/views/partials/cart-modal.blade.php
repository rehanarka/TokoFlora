<div data-cart-modal class="fixed inset-0 z-50 hidden bg-slate-950/40 p-4">
    <div class="ml-auto flex h-full w-full max-w-md flex-col rounded-lg bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-stone-200 px-5 py-4">
            <div>
                <h2 class="text-lg font-bold text-slate-950">Keranjang</h2>
                <p class="text-sm text-slate-500">{{ $carts->count() }} item siap checkout</p>
            </div>
            <button type="button" data-cart-toggle class="grid h-9 w-9 place-items-center rounded-lg border border-stone-200 text-slate-600 hover:bg-stone-50">x</button>
        </div>

        <div class="flex-1 overflow-y-auto px-5 py-3">
            @forelse ($carts as $cart)
                <div class="flex gap-3 border-b border-stone-100 py-4">
                    <div class="grid h-10 w-10 flex-none place-items-center rounded-lg bg-emerald-50 text-sm font-bold text-emerald-800">{{ strtoupper(substr($cart->jenis, 0, 1)) }}</div>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-slate-950">{{ optional($cart->product)->nama_product ?? 'Produk terhapus' }}</p>
                        <p class="text-sm text-slate-500">{{ $cart->jenis }} x {{ $cart->jumlah }}</p>
                        <p class="mt-1 text-sm font-bold text-emerald-800">Rp {{ number_format($cart->total_harga, 0, ',', '.') }}</p>
                    </div>
                    <form action="{{ route('cart.destroy', $cart->id) }}" method="POST" onsubmit="return confirm('Hapus item ini dari keranjang?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-md px-2 py-1 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                    </form>
                </div>
            @empty
                <div class="grid h-full place-items-center text-center">
                    <div>
                        <p class="font-semibold text-slate-800">Keranjang kosong</p>
                        <p class="mt-1 text-sm text-slate-500">Tambahkan transaksi dari halaman jual barang.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="border-t border-stone-200 p-5">
            <div class="mb-4 flex items-center justify-between text-sm">
                <span class="text-slate-500">Total keranjang</span>
                <span class="text-lg font-bold text-slate-950">Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
            </div>
            <form action="{{ route('cart.checkout_print') }}" method="POST">
                @csrf
                <button type="submit" class="w-full rounded-lg bg-emerald-700 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-800">Simpan & Print</button>
            </form>
        </div>
    </div>
</div>
