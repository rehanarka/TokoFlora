@php
    $navItems = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'initial' => 'D'],
        ['label' => 'Tambah Barang', 'route' => 'product.create', 'initial' => '+'],
        ['label' => 'Stok Produk', 'route' => 'product.show', 'initial' => 'S'],
        ['label' => 'Jual Barang', 'route' => 'jual.form', 'initial' => 'J'],
        ['label' => 'Riwayat', 'route' => 'riwayat_transaksi', 'initial' => 'R'],
        ['label' => 'Edit Produk', 'route' => 'edit-produk', 'initial' => 'E'],
        ['label' => 'Hapus Transaksi', 'route' => 'transactions.index', 'initial' => 'H'],
    ];
@endphp

<div data-sidebar-overlay data-sidebar-close class="fixed inset-0 z-40 hidden bg-slate-950/35 lg:hidden"></div>

<aside data-sidebar class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-emerald-950/10 bg-emerald-950 text-white shadow-2xl transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
    <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="grid h-10 w-10 place-items-center rounded-lg bg-white">
                <img src="{{ asset('/images/logo_flora.PNG') }}" alt="Toko Flora" class="h-8 w-8 object-contain">
            </span>
            <span>
                <span class="block font-playfair text-xl font-bold leading-none">Toko Flora</span>
                <span class="text-xs text-emerald-100">Inventory & POS</span>
            </span>
        </a>
        <button type="button" data-sidebar-close class="grid h-9 w-9 place-items-center rounded-lg border border-white/10 text-white lg:hidden" aria-label="Tutup menu">x</button>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5">
        @foreach ($navItems as $item)
            @php $active = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold transition {{ $active ? 'bg-white text-emerald-950 shadow-sm' : 'text-emerald-50 hover:bg-white/10' }}">
                <span class="grid h-8 w-8 place-items-center rounded-md {{ $active ? 'bg-emerald-100 text-emerald-900' : 'bg-white/10 text-white' }}">{{ $item['initial'] }}</span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="border-t border-white/10 p-4">
        @csrf
        <button type="submit" class="w-full rounded-lg bg-white/10 px-4 py-3 text-left text-sm font-semibold text-white hover:bg-white/15">Logout</button>
    </form>
</aside>
