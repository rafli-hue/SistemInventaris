<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'kode_aset',
        'nama_barang',
        'kategori_id',
        'ruangan_id',
        'supplier_id',
        'jumlah',
        'kondisi',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}