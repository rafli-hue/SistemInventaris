<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index()
    {
        $ruangans = Ruangan::withCount('barangs')->latest()->get();
        return view('ruangan.index', compact('ruangans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruangan' => 'required|string|max:100',
            'lantai' => 'required|string|max:50',
            'penanggung_jawab' => 'required|string|max:100',
        ], [
            'nama_ruangan.required' => 'Nama ruangan wajib diisi.',
            'lantai.required' => 'Lokasi lantai wajib diisi.',
            'penanggung_jawab.required' => 'Nama penanggung jawab wajib diisi.',
        ]);

        Ruangan::create($validated);

        return redirect()->route('ruangan.index')
            ->with('success', 'Ruangan baru berhasil ditambahkan.');
    }

    public function update(Request $request, Ruangan $ruangan)
    {
        $validated = $request->validate([
            'nama_ruangan' => 'required|string|max:100',
            'lantai' => 'required|string|max:50',
            'penanggung_jawab' => 'required|string|max:100',
        ], [
            'nama_ruangan.required' => 'Nama ruangan wajib diisi.',
            'lantai.required' => 'Lokasi lantai wajib diisi.',
            'penanggung_jawab.required' => 'Nama penanggung jawab wajib diisi.',
        ]);

        $ruangan->update($validated);

        return redirect()->route('ruangan.index')
            ->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan)
    {
        $ruangan->delete();

        return redirect()->route('ruangan.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }
}