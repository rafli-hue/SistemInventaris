@extends('layouts.app')

@section('title', 'Data Barang Inventaris')

@section('content')
    <div class="card-saas overflow-hidden">
        <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Seluruh Aset & Barang</h5>
                <p class="text-muted small mb-0">Kelola rincian barang, lokasi penempatan ruangan, asal supplier, dan status kondisi.</p>
            </div>
            <a href="{{ route('barang.create') }}" class="btn btn-indigo rounded-3 px-3 py-2 fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Tambah Barang
            </a>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Kode Aset</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi Ruangan</th>
                        <th>Supplier</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th class="text-end" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $barang)
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace px-2 py-1">
                                    {{ $barang->kode_aset }}
                                </span>
                            </td>
                            <td class="fw-semibold text-dark">{{ $barang->nama_barang }}</td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                                    {{ $barang->kategori->nama_kategori }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-medium text-dark">{{ $barang->ruangan->nama_ruangan }}</div>
                                <small class="text-muted">{{ $barang->ruangan->lantai }}</small>
                            </td>
                            <td class="text-muted">{{ $barang->supplier->nama_supplier }}</td>
                            <td class="fw-semibold">{{ $barang->jumlah }} Unit</td>
                            <td>
                                @if ($barang->kondisi === 'Baik')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">
                                        <i class="bi bi-check-circle me-1"></i> Baik
                                    </span>
                                @elseif ($barang->kondisi === 'Perlu Servis')
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">
                                        <i class="bi bi-tools me-1"></i> Perlu Servis
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">
                                        <i class="bi bi-x-circle me-1"></i> Rusak
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('barang.edit', $barang->id) }}"
                                   class="btn btn-sm btn-light border text-primary rounded-2 me-1" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data barang {{ $barang->nama_barang }}?')">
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
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-pc-display-horizontal fs-2 d-block mb-2 opacity-50"></i>
                                Belum ada data barang inventaris. Klik tombol <strong>Tambah Barang</strong> di kanan atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection