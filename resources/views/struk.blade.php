<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk Pembayaran</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-xs font-mono px-4 py-2 max-w-xs mx-auto">

  <div class="text-center mb-2">
    <h2 class="text-base font-bold uppercase">Toko Flora</h2>
    <p class="text-[10px]">Jl. Gatot Subroto No.5-72</p>
    <p class="text-[10px]">Banyuwangi, Jawa Timur</p>
    <p class="text-[10px]">083853400885</p>
  </div>

  <hr class="border-dashed border-t border-black my-2">

  <p class="text-[10px]">Tanggal: 07 Jul 2025 17:00</p>

  <table class="w-full text-[11px] mb-2">
    <thead>
      <tr>
        <th class="text-left">Produk</th>
        <th class="text-right">Qty</th>
        <th class="text-right">Total</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Beras (Satuan)</td>
        <td class="text-right">2</td>
        <td class="text-right">Rp 10.000</td>
      </tr>
      <tr>
        <td>Gula (Kemasan)</td>
        <td class="text-right">1</td>
        <td class="text-right">Rp 7.000</td>
      </tr>
    </tbody>
  </table>

  <hr class="border-dashed border-t border-black my-2">

  <div class="text-right font-bold text-[12px]">
    Total: Rp 17.000
  </div>

  <p class="text-center mt-2 text-[11px]">Terima Kasih</p>
  <p class="text-center mt-2 text-[11px]">Silahkan Datang Kembali</p>

  {{-- Ini tombol yang kita UJI --}}
  <div class="mt-4 flex justify-center gap-2">
    <a 
      href="intent:#Intent;scheme=rawbt;package=ru.a402d.rawbtprinter;S.rawbt_text=TOKO%20FLORA%0AJl.%20Gatot%20Subroto%20No.5-72%0ABanyuwangi%2C%20Jawa%20Timur%0A083853400885%0A===================%0ABeras%20%28Satuan%29%20x2%20-%20Rp%2010.000%0AGula%20%28Kemasan%29%20x1%20-%20Rp%207.000%0A===================%0ATOTAL%3A%20Rp%2017.000%0ATerima%20kasih%0ASilahkan%20datang%20kembali%0A;end"
      class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700">
      Cetak via RawBT
    </a>
  </div>

</body>
</html>