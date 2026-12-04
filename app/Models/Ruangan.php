<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $fillable = ['nama_ruangan', 'lantai', 'penanggung_jawab'];

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}