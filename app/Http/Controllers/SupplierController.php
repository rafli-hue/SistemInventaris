<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('barangs')->latest()->get();
        return view('supplier.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'kontak' => 'required|string|max:50',
            'alamat' => 'nullable|string|max:500',
        ], [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'kontak.required' => 'Kontak supplier wajib diisi.',
        ]);

        Supplier::create($validated);

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier baru berhasil ditambahkan.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'kontak' => 'required|string|max:50',
            'alamat' => 'nullable|string|max:500',
        ], [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'kontak.required' => 'Kontak supplier wajib diisi.',
        ]);

        $supplier->update($validated);

        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}