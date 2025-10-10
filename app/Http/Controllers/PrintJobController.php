<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrintJobController extends Controller
{
    public function check()
    {
        $items = DB::table('prints')
            ->join('products', 'prints.product_id', '=', 'products.id_product')
            ->select('products.nama_product', 'prints.jenis', 'prints.jumlah', 'prints.total_harga')
            ->get();

        if ($items->isEmpty()) {
            return response()->json(['has_job' => false]);
        }

        return response()->json([
            'has_job' => true,
            'job_id' => 1,
            'payload' => ['items' => $items]
        ]);
    }

    public function markPrinted(Request $request)
    {
        DB::table('prints')->truncate();

        return response()->json(['success' => true]);
    }
}
