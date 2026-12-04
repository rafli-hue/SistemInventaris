@extends('layouts.app')

@section('title', 'Tambah Barang Baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-saas overflow-hidden">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">Formulir Tambah Aset Baru</h5>
                        <p class="text-muted small mb-0">Lengkapi informasi identitas barang, lokasi penempatan, dan kondisinya.</p>
                    </div>
                    <a href="{{ route('barang.index') }}" class="btn btn-sm btn-light border rounded-3 px-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('barang.store') }}" method="POST" class="p-4">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small">Kode Aset <span class="text-danger">*</span></label>
                            <input type="text" name="kode_aset"
                                   class="form-control font-monospace rounded-3 @error('kode_aset') is-invalid @enderror"
                                   value="{{ old('kode_aset') }}" placeholder="Contoh: AST-2026-001" required>
                            @error('kode_aset')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-7">
                            <label class="form-label fw-semibold small">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang"
                                   class="form-control rounded-3 @error('nama_barang') is-invalid @enderror"
                                   value="{{ old('nama_barang') }}" placeholder="Contoh: Laptop Asus Vivobook Pro 15" required>
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori_id" class="form-select rounded-3 @error('kategori_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Lokasi Ruangan <span class="text-danger">*</span></label>
                            <select name="ruangan_id" class="form-select rounded-3 @error('ruangan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Ruangan --</option>
                                @foreach ($ruangans as $ruangan)
                                    <option value="{{ $ruangan->id }}" {{ old('ruangan_id') == $ruangan->id ? 'selected' : '' }}>
                                        {{ $ruangan->nama_ruangan }} ({{ $ruangan->lantai }})
                                    </option>
                                @endforeach
                            </select>
                            @error('ruangan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Supplier <span class="text-danger">*</span></label>
                            <select name="supplier_id" class="form-select rounded-3 @error('supplier_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->nama_supplier }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Jumlah Unit <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" min="1"
                                   class="form-control rounded-3 @error('jumlah') is-invalid @enderror"
                                   value="{{ old('jumlah', 1) }}" required>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Kondisi Fisik <span class="text-danger">*</span></label>
                            <select name="kondisi" class="form-select rounded-3 @error('kondisi') is-invalid @enderror" required>
                                <option value="Baik" {{ old('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Perlu Servis" {{ old('kondisi') == 'Perlu Servis' ? 'selected' : '' }}>Perlu Servis</option>
                                <option value="Rusak" {{ old('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                            </select>
                            @error('kondisi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('barang.index') }}" class="btn btn-light border rounded-3 px-4">Batal</a>
                        <button type="submit" class="btn btn-indigo rounded-3 px-4 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i> Simpan Data Barang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection