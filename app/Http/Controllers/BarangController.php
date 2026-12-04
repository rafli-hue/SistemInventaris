<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Ruangan;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with(['kategori', 'ruangan', 'supplier'])->latest()->get();
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $ruangans = Ruangan::orderBy('nama_ruangan')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('barang.create', compact('kategoris', 'ruangans', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_aset' => 'required|string|max:50|unique:barangs,kode_aset',
            'nama_barang' => 'required|string|max:150',
            'kategori_id' => 'required|exists:kategoris,id',
            'ruangan_id' => 'required|exists:ruangans,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:Baik,Perlu Servis,Rusak',
        ], [
            'kode_aset.required' => 'Kode aset wajib diisi.',
            'kode_aset.unique' => 'Kode aset ini sudah terdaftar, gunakan kode lain.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori_id.required' => 'Silakan pilih kategori barang.',
            'ruangan_id.required' => 'Silakan pilih lokasi ruangan.',
            'supplier_id.required' => 'Silakan pilih supplier.',
            'jumlah.required' => 'Jumlah unit wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah minimal adalah 1 unit.',
            'kondisi.required' => 'Status kondisi wajib dipilih.',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang inventaris berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $ruangans = Ruangan::orderBy('nama_ruangan')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('barang.edit', compact('barang', 'kategoris', 'ruangans', 'suppliers'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_aset' => 'required|string|max:50|unique:barangs,kode_aset,' . $barang->id,
            'nama_barang' => 'required|string|max:150',
            'kategori_id' => 'required|exists:kategoris,id',
            'ruangan_id' => 'required|exists:ruangans,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:Baik,Perlu Servis,Rusak',
        ], [
            'kode_aset.required' => 'Kode aset wajib diisi.',
            'kode_aset.unique' => 'Kode aset ini sudah digunakan oleh barang lain.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori_id.required' => 'Silakan pilih kategori barang.',
            'ruangan_id.required' => 'Silakan pilih lokasi ruangan.',
            'supplier_id.required' => 'Silakan pilih supplier.',
            'jumlah.required' => 'Jumlah unit wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah minimal adalah 1 unit.',
            'kondisi.required' => 'Status kondisi wajib dipilih.',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang inventaris berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }
}