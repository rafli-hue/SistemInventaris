@extends('layouts.app')

@section('title', 'Manajemen Supplier')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-saas overflow-hidden">
        <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Supplier / Vendor</h5>
                <p class="text-muted small mb-0">Kelola data penyedia barang dan mitra pengadaan aset instansi.</p>
            </div>
            <button type="button" class="btn btn-indigo rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Supplier
            </button>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Supplier</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th>Total Pasokan</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $index => $supplier)
                        <tr>
                            <td class="text-muted">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $supplier->nama_supplier }}</td>
                            <td><span class="font-monospace small">{{ $supplier->kontak }}</span></td>
                            <td class="text-muted">{{ $supplier->alamat ?? '-' }}</td>
                            <td>
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">
                                    {{ $supplier->barangs_count }} Item
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-light border text-primary rounded-2 me-1"
                                        data-bs-toggle="modal" data-bs-target="#editModal{{ $supplier->id }}" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger rounded-2" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-truck fs-2 d-block mb-2 opacity-50"></i>
                                Belum ada data supplier. Klik tombol <strong>Tambah Supplier</strong> di kanan atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('supplier.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-bottom px-4 py-3">
                        <h6 class="modal-title fw-bold">Tambah Supplier Baru</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Supplier <span class="text-danger">*</span></label>
                            <input type="text" name="nama_supplier" class="form-control rounded-3" placeholder="Contoh: PT Mitra Teknologi Nusantara" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Kontak (No. HP / Email) <span class="text-danger">*</span></label>
                            <input type="text" name="kontak" class="form-control rounded-3" placeholder="Contoh: 0812-3456-7890" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold small">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control rounded-3" rows="3" placeholder="Alamat kantor atau toko supplier (opsional)"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-indigo rounded-3 px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    @foreach ($suppliers as $supplier)
        <div class="modal fade" id="editModal{{ $supplier->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-bottom px-4 py-3">
                            <h6 class="modal-title fw-bold">Edit Supplier</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nama Supplier <span class="text-danger">*</span></label>
                                <input type="text" name="nama_supplier" class="form-control rounded-3" value="{{ $supplier->nama_supplier }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Kontak (No. HP / Email) <span class="text-danger">*</span></label>
                                <input type="text" name="kontak" class="form-control rounded-3" value="{{ $supplier->kontak }}" required>
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-semibold small">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control rounded-3" rows="3">{{ $supplier->alamat }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-top px-4 py-3">
                            <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-indigo rounded-3 px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection