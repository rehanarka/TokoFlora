<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_transaksi';
    protected $fillable = [
        'id_product',
        'harga_satuan',
        'jumlah',
        'jenis',
        'total_harga',
        'tanggal',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product', 'id_product');
    }
}

