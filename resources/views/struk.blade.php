<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white px-4 py-3 font-mono text-[11px] text-slate-950">
    @php
        $total = collect($items ?? [])->sum('total_harga');
        $rawText = "TOKO FLORA\nJl. Gatot Subroto No.5-72\nBanyuwangi, Jawa Timur\n083853400885\n";
        $rawText .= "==============================\n";
        foreach (($items ?? []) as $item) {
            $rawText .= $item['nama_product'].' ('.$item['jenis'].') x'.$item['jumlah'].' - Rp '.number_format($item['total_harga'], 0, ',', '.')."\n";
        }
        $rawText .= "==============================\nTOTAL: Rp ".number_format($total, 0, ',', '.')."\nTerima kasih\nSilahkan datang kembali\n";
    @endphp

    <main class="mx-auto max-w-xs">
        <div class="text-center">
            <h1 class="text-base font-bold uppercase">Toko Flora</h1>
            <p>Jl. Gatot Subroto No.5-72</p>
            <p>Banyuwangi, Jawa Timur</p>
            <p>083853400885</p>
        </div>

        <div class="my-3 border-t border-dashed border-slate-950"></div>

        <p>Tanggal: {{ now()->format('d M Y H:i') }}</p>

        <table class="mt-3 w-full">
            <thead>
                <tr>
                    <th class="text-left">Produk</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse (($items ?? []) as $item)
                    <tr class="align-top">
                        <td class="py-1">{{ $item['nama_product'] }} ({{ $item['jenis'] }})</td>
                        <td class="py-1 text-right">{{ $item['jumlah'] }}</td>
                        <td class="py-1 text-right">Rp {{ number_format($item['total_harga'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-4 text-center">Tidak ada item.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="my-3 border-t border-dashed border-slate-950"></div>

        <div class="text-right text-sm font-bold">Total: Rp {{ number_format($total, 0, ',', '.') }}</div>

        <p class="mt-3 text-center">Terima Kasih</p>
        <p class="text-center">Silahkan Datang Kembali</p>

        <div class="no-print mt-5 flex justify-center gap-2">
            <a href="{{ route('jual.form') }}" class="rounded bg-slate-800 px-3 py-2 text-xs font-bold text-white">Kembali</a>
            <a href="intent:#Intent;scheme=rawbt;package=ru.a402d.rawbtprinter;S.rawbt_text={{ rawurlencode($rawText) }};end" class="rounded bg-emerald-700 px-3 py-2 text-xs font-bold text-white">Cetak RawBT</a>
        </div>
    </main>

    <style>
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</body>
</html>
