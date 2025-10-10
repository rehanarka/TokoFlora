<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function create()
    {
        return view('tambah_barang');
    }
    public function store(Request $request)
    {
        $validate = $request->validate([
            'nama_product'    => 'required|string',
            'stok_kardus'     => 'required|numeric',
            'isi_per_kardus'  => 'required|numeric',
            'isi_saat_ini'    => 'required|numeric',
            'harga_beli'      => 'required|numeric',
            'harga_kardus'    => 'required|numeric',
            'harga_satuan'    => 'required|numeric',
            'harga_grosir'    => 'required|numeric',
        ], 
        [
            '*.required' => 'Input Tidak Boleh Kosong',
            '*.numeric'  => 'Input Tipe Salah',
            '*.string'   => 'Input Tipe Salah',
        ]);
        $validate['nama_product'] = ucwords(strtolower($validate['nama_product']));
        $existingProduct = Product::where('nama_product', $validate['nama_product'])->first();
        if ($existingProduct) {
            $existingProduct->stok_kardus += $validate['stok_kardus'];
            $existingProduct->save();
            return redirect()->back()->with('success', 'Stok produk berhasil ditambahkan!');
        }
        if ($validate['isi_per_kardus'] == 0) {
            $validate['modal_ecer'] = $validate['harga_beli'];
            $validate['keuntungan_satuan'] = $validate['harga_satuan'] - $validate['modal_ecer'];
            $validate['keuntungan_grosir'] = $validate['harga_grosir'] - $validate['modal_ecer'];
            $validate['keuntungan_perkardus'] = 0;
        }   else{
            $validate['keuntungan_perkardus'] = $validate['harga_kardus'] - $validate['harga_beli'];
            $validate['modal_ecer'] = $validate['harga_beli'] / $validate['isi_per_kardus'];
            $validate['keuntungan_satuan'] = $validate['harga_satuan'] - $validate['modal_ecer'];
            $validate['keuntungan_grosir'] = $validate['harga_grosir'] - $validate['modal_ecer'];
        }
        product::create($validate);
        return redirect()->back()->with('success', 'Produk Berhasil Ditambahkan!');
    }
    public function search(Request $request)
    {
        $query = $request->query('q');

        $result = Product::when($query, function ($queryBuilder) use ($query) {
            return $queryBuilder->where('nama_product', 'like', "%{$query}%");
        })
        ->limit(10)
        ->pluck('nama_product');

        return response()->json($result);
    }
    public function showProduct(Request $request)
{
    $query = Product::query();
    if ($request->filled('search')) {
        $query->where('nama_product', 'like', '%' . $request->search . '%');
    }
    if ($request->filled('sort') && $request->sort === 'stok_terkecil') {
        $query->orderBy('stok_kardus', 'asc')
            ->orderBy('isi_saat_ini', 'asc');
    }
    $products = $query->get();
    return view('stok_produk', compact('products'));
}
public function index()
{
    $today = Carbon::now()->format('Y-m-d');
    
    $transaksiHariIni = DB::table('transactions')
        -> whereDate('created_at', $today)
        -> count();

    $pendapatanHariIni = DB::table('transactions')
        -> whereDate('created_at', $today)
        -> sum('total_harga');

    $totalProduct = DB::table('products')
        -> count();

    $stokSedikit = DB::table('products')
        -> where('stok_kardus', '<', '5')
        -> count();
    
    $startDate = Carbon::now()->subDays(6)->startOfDay();
    $endDate = Carbon::now()->endOfDay();

    $transaksiPerHari = DB::table('transactions')
        ->select(DB::raw('DATE(created_at) as tanggal'), DB::raw('count(*) as total'))
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderBy('tanggal')
        ->get();

    $labels = collect();
    $value = collect();
    for ($i = 0; $i < 7; $i++) {
        $tanggal = Carbon::now()->subDays(6 - $i)->format('Y-m-d');
        $labels[] = ($tanggal);
        $match = $transaksiPerHari->firstWhere('tanggal', $tanggal);
        $values[] = $match ? $match->total : 0;
    }

    $topItems = DB::table('transactions')
        ->join('products', 'transactions.id_product', '=', 'products.id_product')
        ->select('products.nama_product', DB::raw('COUNT(*) as total'))
        ->groupBy('products.nama_product')
        ->orderByDesc('total')
        ->limit(5)
        ->get();

    $donutLabels = $topItems->pluck('nama_product');
    $donutValues = $topItems->pluck('total');

    return view('dashboard', compact(
        'transaksiHariIni',
        'pendapatanHariIni',
        'totalProduct',
        'stokSedikit',
        'labels',
        'values',
        'donutLabels',
        'donutValues'
    ));
}
}