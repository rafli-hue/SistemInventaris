@extends('layouts.app')

@section('title', 'Ringkasan Dashboard')

@section('content')
    <!-- Banner Sambutan modern persis referensi (Ungu dengan ilustrasi digital) -->
    <div class="card border-0 mb-4 overflow-hidden position-relative" 
         style="background-color: #5C59F2; color: #FFFFFF; border-radius: 1.75rem; min-height: 140px; box-shadow: 0 10px 25px rgba(92, 89, 242, 0.15);">
        <div class="row align-items-center h-100 p-4 gy-3">
            <div class="col-sm-2 text-center text-sm-start d-flex justify-content-center justify-content-sm-start">
                <!-- Sediakan default ilustrasi flat digital, bisa diganti gambarmu sendiri -->
                <img src="https://illustrations.popsy.co/white/achievement.svg" 
                     alt="Admin Illustration" 
                     class="img-fluid" 
                     style="max-height: 110px; width: auto; filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.1));">
            </div>
            <div class="col-sm-10 text-center text-sm-start">
                <h4 class="fw-bold mb-1">Welcome, {{ Auth::user()->name }}</h4>
                <p class="mb-0 opacity-75 small">Here's what's happening with your business today. Pantau data, ruangan, dan penempatan asetmu di sini.</p>
            </div>
        </div>
    </div>

    <!-- Kotak Report KPI (4 Kolom + Dotted Tambah) -->
    <h6 class="fw-bold text-dark mb-3">Report</h6>
    <div class="row g-3 mb-5">
        <!-- Card 1: Total Aset -->
        <div class="col">
            <div class="card-saas h-100 p-4 text-center d-flex flex-column align-items-center" style="min-width: 130px; border-radius: 1.25rem;">
                <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 42px; height: 42px; background-color: #EEEDFF; color: #4844EB;">
                    <i class="bi bi-boxes fs-5"></i>
                </div>
                <small class="text-muted fw-semibold" style="font-size: 0.72rem;">Aset Total</small>
                <h3 class="fw-bold text-dark mb-0 mt-1">{{ $totalBarang }}</h3>
            </div>
        </div>

        <!-- Card 2: Ruangan -->
        <div class="col">
            <div class="card-saas h-100 p-4 text-center d-flex flex-column align-items-center" style="min-width: 130px; border-radius: 1.25rem;">
                <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 42px; height: 42px; background-color: #E2FAFC; color: #0EA5E9;">
                    <i class="bi bi-building fs-5"></i>
                </div>
                <small class="text-muted fw-semibold" style="font-size: 0.72rem;">Ruangan</small>
                <h3 class="fw-bold text-dark mb-0 mt-1">{{ $totalRuangan }}</h3>
            </div>
        </div>

        <!-- Card 3: Kondisi Baik -->
        <div class="col">
            <div class="card-saas h-100 p-4 text-center d-flex flex-column align-items-center" style="min-width: 130px; border-radius: 1.25rem;">
                <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 42px; height: 42px; background-color: #E2FBF0; color: #10B981;">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                </div>
                <small class="text-muted fw-semibold" style="font-size: 0.72rem;">Aset Baik</small>
                <h3 class="fw-bold text-success mb-0 mt-1">{{ $kondisiBaik }}</h3>
            </div>
        </div>

        <!-- Card 4: Rusak / Perlu Servis -->
        <div class="col">
            <div class="card-saas h-100 p-4 text-center d-flex flex-column align-items-center" style="min-width: 130px; border-radius: 1.25rem;">
                <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 42px; height: 42px; background-color: #FFF2E8; color: #F97316;">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                </div>
                <small class="text-muted fw-semibold" style="font-size: 0.72rem;">Rusak / Servis</small>
                <h3 class="fw-bold text-warning mb-0 mt-1">{{ $perluPerhatian }}</h3>
            </div>
        </div>

        <!-- Card 5: Tambah cepat (Dotted outline +) -->
        <div class="col">
            <a href="{{ route('barang.create') }}" class="text-decoration-none d-block h-100">
                <div class="h-100 p-4 d-flex flex-column align-items-center justify-content-center border border-2 border-dashed rounded-4" 
                     style="border-style: dashed !important; border-color: #CBD5E1 !important; background-color: transparent; min-height: 120px; transition: background-color 0.15s;">
                    <i class="bi bi-plus-lg text-secondary fs-3 mb-1"></i>
                    <span class="text-secondary small fw-bold">Add</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Gabungan Grid Visual Detail -->
    <div class="row g-4">
        <!-- Area Tabel 5 Aset Terbaru -->
        <div class="col-lg-8">
            <div class="card-saas overflow-hidden">
                <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Aset Terbaru Ditambahkan</h6>
                    <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Kode Aset</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Ruangan</th>
                                <th>Jumlah</th>
                                <th>Kondisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barangTerbaru as $item)
                                <tr>
                                    <td><span class="badge bg-light text-dark border font-monospace">{{ $item->kode_aset }}</span></td>
                                    <td class="fw-semibold">{{ $item->nama_barang }}</td>
                                    <td>{{ $item->kategori->nama_kategori }}</td>
                                    <td>{{ $item->ruangan->nama_ruangan }}</td>
                                    <td>{{ $item->jumlah }} Unit</td>
                                    <td>
                                        @if ($item->kondisi === 'Baik')
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Baik</span>
                                        @elseif ($item->kondisi === 'Perlu Servis')
                                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">Perlu Servis</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Rusak</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada data aset. Mulai tambahkan master data Kategori, Ruangan, dan Supplier terlebih dahulu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Area Informasi Kanan Modern (Last Additions & Grafik Ringkasan) -->
        <div class="col-lg-4">
            <div class="card-saas h-100 p-4">
                <h6 class="fw-bold text-dark mb-4">Aktivitas Terakhir</h6>
                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 text-primary border rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                        <div>
                            <div class="fw-bold small text-dark">Data Barang baru diinput</div>
                            <small class="text-muted" style="font-size: 0.72rem;">Sistem terhubung 2026</small>
                        </div>
                    </div>
                </div>

                <!-- Modifikasi visual kurva ringkasan kecil -->
                <div class="card p-3 border-0 mt-auto" style="background-color: #5C59F2; color: white; border-radius: 1.25rem;">
                    <span class="small fw-semibold opacity-75">Statistik Aset</span>
                    <h5 class="fw-bold mt-1">Sistem Aktif</h5>
                    <div class="d-flex justify-content-between align-items-end mt-3" style="height: 45px;">
                        <span class="small opacity-50">{{ date('Y') }}</span>
                        <!-- Elemen visual kurva tiruan -->
                        <div class="d-flex gap-1 align-items-end flex-grow-1 justify-content-center">
                            <div class="bg-white bg-opacity-25 rounded-pill" style="width: 4px; height: 15px;"></div>
                            <div class="bg-white bg-opacity-25 rounded-pill" style="width: 4px; height: 25px;"></div>
                            <div class="bg-white bg-opacity-50 rounded-pill" style="width: 4px; height: 12px;"></div>
                            <div class="bg-white bg-opacity-25 rounded-pill" style="width: 4px; height: 32px;"></div>
                            <div class="bg-white bg-opacity-75 rounded-pill" style="width: 4px; height: 28px;"></div>
                            <div class="bg-white rounded-pill" style="width: 4px; height: 45px;"></div>
                        </div>
                        <span class="small fw-bold">Live</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection