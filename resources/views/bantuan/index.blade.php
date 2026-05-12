@extends('layouts.app')

@section('title', 'Bantuan & Panduan')

@section('content')
    <!-- Page Title -->
    <div class="mb-5">
        <h2 class="page-title">
            <i class="bi bi-question-circle"></i> Bantuan & Panduan
        </h2>
        <p class="page-subtitle">Panduan penggunaan Frozeria Stock</p>
    </div>

    <!-- Tab Navigation -->
    <ul class="nav nav-tabs mb-4" id="bantuan-tabs" role="tablist" style="border-bottom-color: #e5e7eb !important;">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="barang-tab" data-bs-toggle="tab" 
                    data-bs-target="#barang-panel" type="button" style="color: #2d5a8c;">
                <i class="bi bi-box-seam"></i> Barang
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="stok-tab" data-bs-toggle="tab" 
                    data-bs-target="#stok-panel" type="button" style="color: #2d5a8c;">
                <i class="bi bi-graph-up"></i> Stok
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="kategori-tab" data-bs-toggle="tab" 
                    data-bs-target="#kategori-panel" type="button" style="color: #2d5a8c;">
                <i class="bi bi-tags"></i> Kategori
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="bantuan-content">
        <!-- Tab: Barang -->
        <div class="tab-pane fade show active" id="barang-panel" role="tabpanel">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-plus-circle"></i> Cara Menambah Barang Baru
                            </h5>
                        </div>
                        <div class="card-body">
                            <ol class="list-group list-group-numbered">
                                <li class="list-group-item border-0 ps-0">
                                    Klik tombol <strong>"+ Tambah Barang"</strong> di navbar atau dashboard
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Isi form dengan data barang:
                                    <ul class="small mt-2">
                                        <li>Nama barang (wajib)</li>
                                        <li>Pilih kategori (wajib)</li>
                                        <li>Satuan barang: kg, pcs, pack, liter, dll</li>
                                        <li>Jumlah stok awal</li>
                                        <li>Harga beli dan jual</li>
                                    </ul>
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Opsional: upload foto barang dan isi data tambahan
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Klik <strong>"Simpan Barang"</strong>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="bi bi-pencil"></i> Cara Edit Barang
                            </h5>
                        </div>
                        <div class="card-body">
                            <ol class="list-group list-group-numbered">
                                <li class="list-group-item border-0 ps-0">
                                    Cari barang di dashboard atau klik tombol <strong>Edit</strong>
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Ubah data yang ingin diperbarui
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Klik <strong>"Perbarui Barang"</strong>
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Data akan tersimpan dan tersinkronisasi di sistem
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-trash"></i> Cara Hapus Barang
                            </h5>
                        </div>
                        <div class="card-body">
                            <ol class="list-group list-group-numbered">
                                <li class="list-group-item border-0 ps-0">
                                    Klik tombol <strong>Hapus</strong> pada barang yang ingin dihapus
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Konfirmasi penghapusan di modal
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Barang akan dihapus dari sistem
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <strong class="text-danger">⚠️ Tindakan ini tidak dapat dibatalkan!</strong>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: Stok -->
        <div class="tab-pane fade" id="stok-panel" role="tabpanel">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-graph-up"></i> Update Stok Barang Masuk
                            </h5>
                        </div>
                        <div class="card-body">
                            <ol class="list-group list-group-numbered">
                                <li class="list-group-item border-0 ps-0">
                                    Di dashboard, cari barang yang akan di-update stoknya
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Klik tombol <strong>Edit</strong>
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Ubah nilai di kolom <strong>"Jumlah Stok"</strong>
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Klik <strong>"Perbarui Barang"</strong>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-info-circle"></i> Memahami Status Stok
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <span class="badge bg-success">Stok Tersedia</span>
                                <p class="small mt-2 mb-0">Stok barang mencukupi (> 20 unit)</p>
                            </div>
                            <div class="mb-3">
                                <span class="badge bg-warning">Stok Menipis</span>
                                <p class="small mt-2 mb-0">Stok barang hampir habis (< 20 unit)</p>
                            </div>
                            <div class="mb-0">
                                <span class="badge bg-danger">Stok Habis</span>
                                <p class="small mt-2 mb-0">Barang tidak tersedia (0 unit)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="bi bi-exclamation-triangle"></i> Stok Minimum
                            </h5>
                        </div>
                        <div class="card-body">
                            <p>Atur stok minimum untuk setiap barang agar mendapat notifikasi saat stok hampir habis.</p>
                            <p class="small mb-0">
                                <strong>Contoh:</strong> Jika stok minimum = 10 unit, sistem akan memberikan peringatan 
                                saat stok barang tersisa kurang dari 10 unit.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: Kategori -->
        <div class="tab-pane fade" id="kategori-panel" role="tabpanel">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-plus-circle"></i> Tambah Kategori
                            </h5>
                        </div>
                        <div class="card-body">
                            <ol class="list-group list-group-numbered">
                                <li class="list-group-item border-0 ps-0">
                                    Buka menu <strong>"Kategori"</strong> di navbar
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Klik tombol <strong>"+ Tambah Kategori"</strong>
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Isi nama kategori (wajib) dan deskripsi (opsional)
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    Klik <strong>"Simpan Kategori"</strong>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-info-circle"></i> Contoh Kategori Frozeria
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item border-0">🐔 Ayam (frozen)</li>
                                <li class="list-group-item border-0">🦐 Seafood (frozen)</li>
                                <li class="list-group-item border-0">🥩 Sapi / Daging</li>
                                <li class="list-group-item border-0">🥦 Sayuran (frozen)</li>
                                <li class="list-group-item border-0">🍗 Siap Saji / Nugget</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="bi bi-pencil"></i> Edit & Hapus Kategori
                            </h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Edit Kategori:</strong></p>
                            <ol class="small mb-3">
                                <li>Klik tombol "Edit" pada kategori yang ingin diubah</li>
                                <li>Ubah nama atau deskripsi</li>
                                <li>Klik "Perbarui Kategori"</li>
                            </ol>
                            <p><strong>Hapus Kategori:</strong></p>
                            <ol class="small">
                                <li>Klik tombol "Hapus" pada kategori</li>
                                <li>Konfirmasi penghapusan</li>
                                <li>Kategori akan dihapus (barang tidak akan terhapus)</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <!-- Tips & Trik -->
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">
                <i class="bi bi-lightbulb"></i> Tips & Trik
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="alert alert-info mb-0">
                        <strong>💡 Tips Foto:</strong> Gunakan foto barang yang jelas dan berkualitas untuk identifikasi 
                        yang lebih baik. Format JPG atau PNG, maksimal 2MB.
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="alert alert-success mb-0">
                        <strong>✅ Satuan Barang:</strong> Satuan dapat berupa kg, gram, pcs, pack, liter, atau satuan 
                        custom sesuai kebutuhan.
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-warning mb-0">
                        <strong>⚠️ Backup Data:</strong> Pastikan untuk membuat backup data secara berkala untuk menghindari 
                        kehilangan data penting.
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-info mb-0">
                        <strong>🔍 Pencarian:</strong> Gunakan fitur pencarian dan filter untuk menemukan barang dengan cepat 
                        di dashboard.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <!-- Developer Info -->
    <div class="card border-0" style="background: linear-gradient(135deg, #f3f4f6 0%, #f9fafb 100%);">
        <div class="card-header bg-primary text-white border-0" style="background: linear-gradient(90deg, #2d5a8c 0%, #1e3a5f 100%) !important;">
            <h5 class="mb-0">
                <i class="bi bi-person-vcard"></i> Informasi Developer
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <small class="text-muted fw-bold">NAMA LENGKAP</small>
                        <p class="mb-0 fs-5 fw-bold">Ahmad Faza A F</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted fw-bold">NOMOR IDENTITAS MAHASISWA</small>
                        <p class="mb-0 fs-5 fw-bold">2241720186</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <small class="text-muted fw-bold">ALAMAT</small>
                        <p class="mb-0 fs-5 fw-bold">Malang</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted fw-bold">NOMOR TELEPON</small>
                        <p class="mb-0 fs-5 fw-bold">085123123123</p>
                    </div>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12">
                    <small class="text-muted fw-bold">EMAIL</small>
                    <p class="mb-0 fs-5 fw-bold">2241720186@student.polinema.ac.id</p>
                </div>
            </div>
        </div>
    </div>
@endsection
