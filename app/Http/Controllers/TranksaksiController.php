<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TranksaksiController extends Controller
{
    
    public function showFormJual()
    {
        return view('jual_barang');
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

    $total_harga = $jumlah * $product->keuntungan_satuan;
    DB::transaction(function () use ($product, $jumlah, $total_harga){
        $product->save();

        Transaction::create([
            'id_product'   => $product->id_product,  
            'harga_satuan' => $product->harga_satuan,
            'jumlah'       => $jumlah,
            'jenis'       => 'Satuan',
            'total_harga'  => $total_harga,
            'tanggal'      => now(),
        ]);
    });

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

    $product->isi_saat_ini -= $jumlah;
    $product->save();

    $total_harga = $jumlah * $product->keuntungan_grosir;
    $product->save();

    DB::transaction(function () use ($product, $jumlah, $total_harga){

        Transaction::create([
            'id_product'   => $product->id_product,  
            'harga_satuan' => $product->harga_grosir,
            'jumlah'       => $jumlah,
            'jenis'       => 'Grosir',
            'total_harga'  => $total_harga,
            'tanggal'      => now(),
        ]);
    });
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

    $product->stok_kardus -= $jumlah;
    $product->save();
    $harga = $product->keuntungan_perkardus * $jumlah;

    DB::transaction(function () use ($product, $jumlah, $harga){
        $product->save();

        Transaction::create([
            'id_product'   => $product->id_product,  
            'harga_satuan' => $product->harga_kardus,
            'jumlah'       => $jumlah,
            'jenis'       => 'Kemasan',
            'total_harga'  => $harga,
            'tanggal'      => now(),
        ]);
    });

    return redirect()->back()->with('success_kemasan', 'Transaksi berhasil!');
    }
    public function riwayatTransaksi(Request $request)
    {
        $query = Transaction::with('product');

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal', [$request->from, $request->to]);
        } else {
            // default ke bulan ini
            $query->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year);
        }

        $transactions = $query->orderBy('id_transaksi', 'asc')->get();
        $totalHariIni = Transaction::whereDate('tanggal', now())->sum('total_harga');
        $totalBulanIni = Transaction::whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year)->sum('total_harga');
        $totalTahunIni = Transaction::whereYear('tanggal', now()->year)->sum('total_harga');

        return view('riwayat_transaksi', compact('transactions', 'totalHariIni', 'totalBulanIni', 'totalTahunIni'));
    }
    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product', 'id_product');
    }
    public function index()
    {
    $transactions = Transaction::orderBy('id_transaksi', 'desc')->get();
    return view('remove_transaksi', compact('transactions'));
    }

public function destroy($id)
{
    $transaksi = Transaction::findOrFail($id);
    $product = Product::find($transaksi->id_product);

    if ($product) {
        if ($transaksi->jenis === 'Kemasan') {
            $product->stok_kardus += $transaksi->jumlah;
        } else {
            $product->isi_saat_ini += $transaksi->jumlah;
            if ($product->isi_per_kardus > 0) {
                while ($product->isi_saat_ini >= $product->isi_per_kardus) {
                    $product->stok_kardus++;
                    $product->isi_saat_ini -= $product->isi_per_kardus;
                }
            }
        }

        $product->save();
    }

    $transaksi->delete();

    return redirect()->back()->with('success', 'Transaksi berhasil dihapus');
}

}