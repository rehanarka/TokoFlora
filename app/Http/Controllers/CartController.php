<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Tampilkan isi keranjang
    public function index()
    {
        $carts = Cart::with('product')->get();
        return view('jual_barang', compact('carts'));
    }

    public function jualsatuan(Request $request)
    {
    $validator = Validator::make($request->all(), [
        'nama_product' => 'required|string',
        'jumlah' => 'required|numeric|min:1',
    ], [
        'nama_product.required' => 'Input Tidak Boleh Kosong',
        'nama_product.string' => 'Tipe Data Salah',
        'jumlah.required' => 'Input Tidak Boleh Kosong',
        'jumlah.numeric' => 'Tipe Data Salah',
        'jumlah.min' => 'Jumlah minimal 1',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator, 'satuan');
    }

    $product = Product::where('nama_product', $request->nama_product)->first();
    if (!$product) {
        return redirect()->back()->withErrors(['nama_product' => 'Produk Tidak Ada'], 'satuan');
    }
        $jumlah = $request->jumlah;

        while ($product->isi_saat_ini < $jumlah && $product->stok_kardus > 0){
        $product->stok_kardus -= 1;
        $product->isi_saat_ini += $product->isi_per_kardus;
    }

    if ($product->isi_saat_ini < $jumlah) {
        return redirect()->back()->withErrors(['jumlah' => 'Stok Tidak Cukup'], 'satuan');
    }

    $product->isi_saat_ini -= $jumlah;
    $product->save();

    $total_harga = $jumlah * $product->harga_satuan;
    $existingCart = Cart::where('product_id', $product->id_product)
        ->where('jenis', 'Satuan')
        ->first();

    if ($existingCart) {
        $existingCart->jumlah += $jumlah;
        $existingCart->total_harga += $jumlah * $product->harga_satuan;
        $existingCart->save();
    } else {
        Cart::create([
            'product_id'   => $product->id_product,  
            'jumlah'       => $jumlah,
            'jenis'        => 'Satuan',
            'harga'        => $product->harga_satuan,
            'total_harga'  => $total_harga,
        ]);

    }
    return redirect()->back()->with('success_satuan', 'Transaksi berhasil!');
}
    public function jualgrosir(Request $request)
    {
    $validator = Validator::make($request->all(), [
        'nama_product_grosir' => 'required|string',
        'jumlah_grosir' => 'required|numeric|min:1',
    ], [
        'nama_product_grosir.required' => 'Input Tidak Boleh Kosong',
        'nama_product_grosir.string' => 'Tipe Data Salah',
        'jumlah_grosir.required' => 'Input Tidak Boleh Kosong',
        'jumlah_grosir.numeric' => 'Tipe Data Salah',
        'jumlah_grosir.min' => 'Jumlah minimal 1',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator, 'grosir');
    }

    $product = Product::where('nama_product', $request->nama_product_grosir)->first();
    if (!$product) {
        return redirect()->back()->withErrors(['nama_product' => 'Produk Tidak Ada'], 'grosir');
    }

    $jumlah = $request->jumlah_grosir;

    while ($product->isi_saat_ini < $jumlah && $product->stok_kardus > 0){
        $product->stok_kardus -= 1;
        $product->isi_saat_ini += $product->isi_per_kardus;
    }

    if ($product->isi_saat_ini < $jumlah) {
        return redirect()->back()->withErrors(['jumlah' => 'Stok Tidak Cukup'], 'grosir');
    }
    $total_harga = $jumlah * $product->harga_grosir;
    $product->isi_saat_ini -= $jumlah;
    $product->save();

    $existingCart = Cart::where('product_id', $product->id_product)
        ->where('jenis', 'Grosir')
        ->first();

    if ($existingCart) {
        $existingCart->jumlah += $jumlah;
        $existingCart->total_harga += $jumlah * $product->harga_grosir;
        $existingCart->save();
    } else {
        Cart::create([
            'product_id'   => $product->id_product,  
            'jumlah'       => $jumlah,
            'jenis'        => 'Grosir',
            'harga'        => $product->harga_grosir,
            'total_harga'  => $total_harga,
        ]);
    }
    return redirect()->back()->with('success_grosir', 'Transaksi berhasil!');
    }
    public function jualkemasan(Request $request)
    {
    $validator = Validator::make($request->all(), [
        'nama_product_kemasan' => 'required|string',
        'jumlah_kemasan' => 'required|numeric|min:1',
    ], [
        'nama_product_kemasan.required' => 'Input Tidak Boleh Kosong',
        'nama_product_kemasan.string' => 'Tipe Data Salah',
        'jumlah_kemasan.required' => 'Input Tidak Boleh Kosong',
        'jumlah_kemasan.numeric' => 'Tipe Data Salah',
        'jumlah_kemasan.min' => 'Jumlah minimal 1',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator, 'kemasan');
    }

    $product = Product::where('nama_product', $request->nama_product_kemasan)->first();
    if (!$product){
        return redirect()->back()->withErrors(['nama_product_kemasan' => 'Produk Tidak Ada'], 'kemasan');
    }

    $jumlah = $request->jumlah_kemasan;
    if ($product->stok_kardus < $jumlah) {
        return redirect()->back()->withErrors(['jumlah_kemasan' => 'Stok Tidak Cukup'], 'kemasan');
    }
    $total_harga = $product->harga_kardus * $jumlah;
    $product->stok_kardus -= $jumlah;
    $product->save();

    $existingCart = Cart::where('product_id', $product->id_product)
        ->where('jenis', 'Kemasan')
        ->first();

    if ($existingCart) {
        $existingCart->jumlah += $jumlah;
        $existingCart->total_harga += $jumlah * $product->harga_kardus;
        $existingCart->save();
    } else {
        Cart::create([
            'product_id'   => $product->id_product,  
            'jumlah'       => $jumlah,
            'jenis'        => 'Kemasan',
            'harga'        => $product->harga_kardus,
            'total_harga'  => $total_harga,
            'tanggal'      => now(),
        ]);
    }
    return redirect()->back()->with('success_kemasan', 'Transaksi berhasil!');
    }
    // Hapus item dari keranjang
public function destroy($id)
{
    $cart = Cart::findOrFail($id);
    $product = Product::findOrFail($cart->product_id);

    // Kembalikan stok sesuai jenis transaksi
    if ($cart->jenis === 'Grosir' || $cart->jenis === 'Satuan') {
        $product->isi_saat_ini += $cart->jumlah;

        // ✅ Cegah infinite loop: hanya jika isi_per_kardus > 0
        if ($product->isi_per_kardus > 0) {
            while ($product->isi_saat_ini >= $product->isi_per_kardus) {
                $product->stok_kardus += 1;
                $product->isi_saat_ini -= $product->isi_per_kardus;
            }
        }
    } elseif ($cart->jenis === 'Kemasan') {
        $product->stok_kardus += $cart->jumlah;
    }

    $product->save();
    $cart->delete();

    return redirect()->back()->with('success', 'Item berhasil dihapus dari keranjang.');
}

public function checkoutAndPrint()
{
    $carts = Cart::with('product')->get();

    if ($carts->isEmpty()) {
        return redirect()->back()->with('error', 'Keranjang kosong.');
    }

    $dataStruk = [];

    DB::table('carts')->update(['is_ready' => true]);

    foreach ($carts as $cart) {
        $product = $cart->product;

        if ($cart->jenis === 'Kemasan') {
            $total_harga = $product->keuntungan_perkardus * $cart->jumlah;
        } else {
            $total_harga = $cart->jenis === 'Satuan'
                ? $cart->jumlah * $product->keuntungan_satuan
                : $cart->jumlah * $product->keuntungan_grosir;
        }

        Transaction::create([
            'id_product'   => $cart->product_id,
            'jumlah'       => $cart->jumlah,
            'jenis'        => ucfirst($cart->jenis),
            'harga_satuan' => $cart->harga,
            'total_harga'  => $total_harga,
            'tanggal'      => now(),
        ]);

        DB::table('prints')->insert([
            'product_id'   => $cart->product_id,
            'jumlah'       => $cart->jumlah,
            'jenis'        => ucfirst($cart->jenis),
            'harga'        => $cart->harga,
            'total_harga'  => $cart->total_harga,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        $dataStruk[] = [
            'nama_product' => $product->nama_product,
            'jenis'        => ucfirst($cart->jenis),
            'jumlah'       => $cart->jumlah,
            'harga'        => $cart->harga,
            'total_harga'  => $cart-> total_harga,
        ];
    }      
    DB::table('carts')->truncate();
    return view('struk', ['items' => $dataStruk]);
}
public function showStruk()
{
    $items = session('struk_data');

    if (!$items) {
        return redirect()->route('dashboard')->with('error', 'Data struk tidak ditemukan.');
    }

    return view('struk', compact('items'));
}
}