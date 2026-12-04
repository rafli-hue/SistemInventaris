@extends('layouts.app')

@section('title', 'Manajemen Ruangan')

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
                <h5 class="fw-bold mb-1">Daftar Lokasi & Ruangan</h5>
                <p class="text-muted small mb-0">Kelola ruangan penyimpanan beserta penanggung jawab masing-masing lokasi.</p>
            </div>
            <button type="button" class="btn btn-indigo rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Ruangan
            </button>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Ruangan</th>
                        <th>Lantai</th>
                        <th>Penanggung Jawab</th>
                        <th>Total Jenis Aset</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ruangans as $index => $ruangan)
                        <tr>
                            <td class="text-muted">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $ruangan->nama_ruangan }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $ruangan->lantai }}</span></td>
                            <td>{{ $ruangan->penanggung_jawab }}</td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3">
                                    {{ $ruangan->barangs_count }} Item
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-light border text-primary rounded-2 me-1"
                                        data-bs-toggle="modal" data-bs-target="#editModal{{ $ruangan->id }}" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('ruangan.destroy', $ruangan->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')">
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
                                <i class="bi bi-building fs-2 d-block mb-2 opacity-50"></i>
                                Belum ada data ruangan. Klik tombol <strong>Tambah Ruangan</strong> di kanan atas.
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
                <form action="{{ route('ruangan.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-bottom px-4 py-3">
                        <h6 class="modal-title fw-bold">Tambah Ruangan Baru</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Ruangan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_ruangan" class="form-control rounded-3" placeholder="Contoh: Lab Komputer 1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Lantai / Gedung <span class="text-danger">*</span></label>
                            <input type="text" name="lantai" class="form-control rounded-3" placeholder="Contoh: Lantai 2 Gedung A" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold small">Penanggung Jawab <span class="text-danger">*</span></label>
                            <input type="text" name="penanggung_jawab" class="form-control rounded-3" placeholder="Contoh: Budi Santoso, S.Kom" required>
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
    @foreach ($ruangans as $ruangan)
        <div class="modal fade" id="editModal{{ $ruangan->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form action="{{ route('ruangan.update', $ruangan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-bottom px-4 py-3">
                            <h6 class="modal-title fw-bold">Edit Ruangan</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nama Ruangan <span class="text-danger">*</span></label>
                                <input type="text" name="nama_ruangan" class="form-control rounded-3" value="{{ $ruangan->nama_ruangan }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Lantai / Gedung <span class="text-danger">*</span></label>
                                <input type="text" name="lantai" class="form-control rounded-3" value="{{ $ruangan->lantai }}" required>
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-semibold small">Penanggung Jawab <span class="text-danger">*</span></label>
                                <input type="text" name="penanggung_jawab" class="form-control rounded-3" value="{{ $ruangan->penanggung_jawab }}" required>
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