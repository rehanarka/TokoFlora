<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_product';

    protected $fillable = [
        'nama_product',
        'stok_kardus',
        'isi_per_kardus',
        'isi_saat_ini',
        'harga_beli', 
        'modal_ecer', 
        'harga_kardus', 
        'harga_satuan',
        'harga_grosir',
        'keuntungan_perkardus',
        'keuntungan_satuan',
        'keuntungan_grosir',
    ];
}
