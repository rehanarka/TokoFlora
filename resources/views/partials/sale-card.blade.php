@php
    $accentClasses = [
        'emerald' => 'bg-emerald-50 text-emerald-900 border-emerald-200',
        'amber' => 'bg-amber-50 text-amber-900 border-amber-200',
        'slate' => 'bg-slate-50 text-slate-900 border-slate-200',
    ][$accent] ?? 'bg-emerald-50 text-emerald-900 border-emerald-200';
@endphp

<div class="panel">
    <div class="mb-5 rounded-lg border px-4 py-3 {{ $accentClasses }}">
        <h3 class="text-lg font-extrabold">{{ $title }}</h3>
        <p class="mt-1 text-sm opacity-80">{{ $caption }}</p>
    </div>

    <form action="{{ $route }}" method="post" autocomplete="off" class="space-y-4" onsubmit="return disableSubmit(this)">
        @csrf
        <label class="block">
            <span class="form-label">Nama Produk</span>
            <div class="relative">
                <input type="text" name="{{ $productName }}" id="{{ $productId }}" data-autocomplete="#{{ $suggestionsId }}" class="form-input" placeholder="Cari produk" required>
                <div id="{{ $suggestionsId }}" class="autocomplete-panel hidden"></div>
            </div>
        </label>

        <label class="block">
            <span class="form-label">{{ $qtyLabel }}</span>
            <input type="text" name="{{ $qtyName }}" inputmode="numeric" class="form-input" placeholder="Masukkan jumlah" required>
        </label>

        @if (session($successKey))
            <div class="alert-success">{{ session($successKey) }}</div>
        @elseif ($errors->{$errorBag}->any())
            <div class="alert-error">{{ $errors->{$errorBag}->first() }}</div>
        @endif

        <button type="submit" class="btn-primary w-full">Tambah ke Keranjang</button>
    </form>
</div>
