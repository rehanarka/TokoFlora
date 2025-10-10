<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class EditProduk extends Component
{
    public $keyword = '';
    public $products = [];
    public $product = null;
    public $selectedField = null;
    public $newValue = '';
    public $confirmingDelete = false;

    public function mount()
    {
        $this->products = Product::all();
    }

    public function search()
    {
        $this->product = null;
        $this->selectedField = null;
        $this->newValue = '';
        
        $this->products = Product::where('nama_product', 'like', '%' . $this->keyword . '%')->get();
    }

    public function selectProduct($id)
    {
        $this->product = Product::find($id);
        $this->selectedField = null;
        $this->newValue = '';
    }

    public function selectField($field)
    {
        $this->selectedField = $field;
        $this->newValue = $this->product->{$field};
    }

public function updateProduct()
{
    $integerFields = ['isi_saat_ini', 'stok_kardus', 'isi_per_kardus', 'harga_satuan', 'harga_grosir', 'harga_kardus', 'harga_beli'];

    if (in_array($this->selectedField, $integerFields)) {
        $this->validate(
            ['newValue' => 'required|numeric|min:0'],
            [
                'newValue.required' => 'Input tidak boleh kosong',
                'newValue.numeric' => 'Input harus berupa angka'
            ]
        );
        $this->product->{$this->selectedField} = (int) $this->newValue;
    } else {
        $this->validate(
            ['newValue' => 'required|string'],
            [
                'newValue.required' => 'Input tidak boleh kosong',
                'newValue.string' => 'Input harus berupa huruf'
            ]
        );
        $this->product->{$this->selectedField} = trim($this->newValue);
    }

    // Jika field yang diubah adalah harga_beli
    if (in_array($this->selectedField, ['harga_beli', 'isi_per_kardus'])) {
        $isi = $this->product->isi_per_kardus ?? 1;
        if ($isi > 0) {
            $modal_ecer = $this->product->harga_beli / $isi;
            $this->product->modal_ecer = $modal_ecer;
            $this->product->keuntungan_perkardus = $this->product->harga_kardus - $this->product->harga_beli;
            $this->product->keuntungan_satuan = $this->product->harga_satuan - $modal_ecer;
            $this->product->keuntungan_grosir = $this->product->harga_grosir - $modal_ecer;
        }
    }

    $this->product->save();

    session()->flash('message', 'Produk berhasil diperbarui.');

    // Refresh daftar produk
    $this->products = Product::where('nama_product', 'like', '%' . $this->keyword . '%')->get();

    $this->selectedField = null;
    $this->newValue = '';
}



    public function render()
    {
        return view('livewire.edit-produk');
    }
    public function konfirmasiHapus()
    {
        $this->confirmingDelete = true;
    }

    public function hapusProduk()
    {
        if ($this->product) {
            $this->product->delete();
            session()->flash('message', 'Produk berhasil dihapus.');
            $this->reset(['product', 'selectedField', 'newValue', 'confirmingDelete']);
            $this->search();
        }
    }
}