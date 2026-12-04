@extends('layouts.app')

@section('title', 'Manajemen Kategori')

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
                <h5 class="fw-bold mb-1">Daftar Kategori Aset</h5>
                <p class="text-muted small mb-0">Kelompokkan jenis barang inventaris agar mudah dicari dan dilaporkan.</p>
            </div>
            <button type="button" class="btn btn-indigo rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
            </button>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Jenis Aset</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $index => $kategori)
                        <tr>
                            <td class="text-muted">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $kategori->nama_kategori }}</td>
                            <td class="text-muted">{{ $kategori->deskripsi ?? '-' }}</td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                                    {{ $kategori->barangs_count }} Item
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-light border text-primary rounded-2 me-1"
                                        data-bs-toggle="modal" data-bs-target="#editModal{{ $kategori->id }}" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini? Semua barang di kategori ini juga akan terhapus.')">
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
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-tags fs-2 d-block mb-2 opacity-50"></i>
                                Belum ada data kategori. Klik tombol <strong>Tambah Kategori</strong> di kanan atas.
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
                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-bottom px-4 py-3">
                        <h6 class="modal-title fw-bold">Tambah Kategori Baru</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kategori" class="form-control rounded-3" placeholder="Contoh: Elektronik & Komputer" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold small">Deskripsi Singkat</label>
                            <textarea name="deskripsi" class="form-control rounded-3" rows="3" placeholder="Keterangan tambahan (opsional)"></textarea>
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
    @foreach ($kategoris as $kategori)
        <div class="modal fade" id="editModal{{ $kategori->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-bottom px-4 py-3">
                            <h6 class="modal-title fw-bold">Edit Kategori</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kategori" class="form-control rounded-3" value="{{ $kategori->nama_kategori }}" required>
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-semibold small">Deskripsi Singkat</label>
                                <textarea name="deskripsi" class="form-control rounded-3" rows="3">{{ $kategori->deskripsi }}</textarea>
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