@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('barang.index') }}">Data Barang</a></li>
            <li class="breadcrumb-item active">{{ $barang->nama }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Foto & Info Utama -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    @if($barang->foto)
                        <img src="{{ asset('storage/' . $barang->foto) }}" 
                             alt="{{ $barang->nama }}" class="img-fluid rounded mb-3" style="max-height: 300px;">
                    @else
                        <div class="bg-light rounded p-5 mb-3" style="background: linear-gradient(135deg, #f0f4f9 0%, #e8f1f8 100%) !important;">
                            <i class="bi bi-image" style="font-size: 4rem; color: #b3c4d8;"></i>
                        </div>
                    @endif

                    <h4 class="mb-2" style="color: #1f2937;">{{ $barang->nama }}</h4>
                    <p class="text-muted mb-3">{{ $barang->deskripsi }}</p>

                    <!-- Badge Kategori & Status -->
                    <div class="mb-3">
                        <span class="badge bg-info mb-2">{{ $barang->kategori->nama }}</span>
                        @if($barang->jumlah_stok == 0)
                            <span class="badge bg-danger">Stok Habis</span>
                        @elseif($barang->jumlah_stok < 20)
                            <span class="badge bg-warning">Stok Menipis</span>
                        @else
                            <span class="badge bg-success">Stok Tersedia</span>
                        @endif
                    </div>

                    <!-- Info Stok -->
                    <div class="bg-light rounded p-3 mb-3">
                        <div class="row">
                            <div class="col-6">
                                <p class="small text-muted mb-1">Jumlah Stok</p>
                                <h5 class="mb-0 @if($barang->jumlah_stok == 0) text-danger @elseif($barang->jumlah_stok < 20) text-warning @else text-success @endif">
                                    {{ $barang->jumlah_stok }} {{ $barang->satuan }}
                                </h5>
                            </div>
                            <div class="col-6">
                                <p class="small text-muted mb-1">Stok Minimum</p>
                                <h5 class="mb-0">{{ $barang->stok_minimum }} {{ $barang->satuan }}</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-grid gap-2">
                        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit Barang
                        </a>
                        <button type="button" class="btn btn-danger" 
                                onclick="konfirmasiHapus('{{ route('barang.destroy', $barang) }}', '{{ $barang->nama }}')">
                            <i class="bi bi-trash"></i> Hapus Barang
                        </button>
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Lengkap -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle"></i> Informasi Lengkap
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Harga -->
                    <div class="mb-4">
                        <h6 class="mb-3">💰 Harga</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="small text-muted mb-1">Harga Beli</p>
                                <p class="h6">Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="small text-muted mb-1">Harga Jual</p>
                                <p class="h6">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @if($barang->harga_jual > 0 && $barang->harga_beli > 0)
                            <p class="small text-success mb-0">
                                Margin: Rp {{ number_format($barang->harga_jual - $barang->harga_beli, 0, ',', '.') }}
                                ({{ round((($barang->harga_jual - $barang->harga_beli) / $barang->harga_beli) * 100, 1) }}%)
                            </p>
                        @endif
                    </div>

                    <hr>

                    <!-- Spesifikasi -->
                    <div class="mb-4">
                        <h6 class="mb-3">📦 Spesifikasi</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p class="small text-muted mb-1">Satuan</p>
                                <p class="mb-0">{{ $barang->satuan }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="small text-muted mb-1">Berat / Ukuran</p>
                                <p class="mb-0">{{ $barang->berat_ukuran ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Penyimpanan -->
                    <div class="mb-4">
                        <h6 class="mb-3">📍 Penyimpanan</h6>
                        <p class="small text-muted mb-1">Lokasi Simpan</p>
                        <p class="mb-0">{{ $barang->lokasi_simpan ?? '-' }}</p>
                    </div>

                    <hr>

                    <!-- Kategori Info -->
                    <div class="mb-4">
                        <h6 class="mb-3">🏷️ Kategori</h6>
                        <p class="small text-muted mb-1">Nama Kategori</p>
                        <p class="mb-2">{{ $barang->kategori->nama }}</p>
                        @if($barang->kategori->deskripsi)
                            <p class="small text-muted mb-1">Deskripsi Kategori</p>
                            <p class="mb-0">{{ $barang->kategori->deskripsi }}</p>
                        @endif
                    </div>

                    <hr>

                    <!-- Waktu -->
                </div>
            </div>
        </div>
    </div>
@endsection
