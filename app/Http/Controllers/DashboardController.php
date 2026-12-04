<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Ruangan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::sum('jumlah');
        $kondisiBaik = Barang::where('kondisi', 'Baik')->sum('jumlah');
        $perluPerhatian = Barang::whereIn('kondisi', ['Perlu Servis', 'Rusak'])->sum('jumlah');
        $totalRuangan = Ruangan::count();
        $barangTerbaru = Barang::with(['kategori', 'ruangan'])->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalBarang',
            'kondisiBaik',
            'perluPerhatian',
            'totalRuangan',
            'barangTerbaru'
        ));
    }
}