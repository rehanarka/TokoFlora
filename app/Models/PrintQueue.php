<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrintQueue extends Model
{
    protected $fillable = ['product_id', 'jumlah', 'jenis', 'harga', 'total_harga'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
