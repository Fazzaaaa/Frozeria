@extends('layouts.app')

@section('title', isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <!-- Page Title -->
    <div class="mb-5">
        <h2 class="page-title">
            <i class="bi bi-tag"></i> 
            {{ isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
        </h2>
        <p class="page-subtitle">
            {{ isset($kategori) ? 'Ubah data kategori yang ada' : 'Tambahkan kategori baru ke sistem' }}
        </p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST"
                          action="{{ isset($kategori) ? route('kategori.update', $kategori) : route('kategori.store') }}">
                        @csrf
                        @if(isset($kategori))
                            @method('PUT')
                        @endif

                        <!-- Nama Kategori -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Masukkan nama kategori" 
                                   value="{{ $kategori->nama ?? old('nama') }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror"
                                      placeholder="Deskripsi kategori..." rows="4">{{ $kategori->deskripsi ?? old('deskripsi') }}</textarea>
                            <small class="form-text text-muted">Jelaskan jenis produk dalam kategori ini</small>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> 
                                {{ isset($kategori) ? 'Perbarui Kategori' : 'Simpan Kategori' }}
                            </button>
                            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-4">
            <div class="card border-info">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="bi bi-info-circle"></i> Informasi
                    </h6>
                </div>
                <div class="card-body">
                    <p class="small mb-3">
                        <strong>Contoh Kategori:</strong>
                    </p>
                    <ul class="small">
                        <li>Ayam (frozen)</li>
                        <li>Seafood (frozen)</li>
                        <li>Sapi / Daging</li>
                        <li>Sayuran (frozen)</li>
                        <li>Siap Saji / Nugget</li>
                    </ul>
                    <hr>
                    <p class="small text-muted mb-0">
                        Kategori membantu mengorganisir produk dan memudahkan pencarian barang.
                    </p>
                </div>
            </div>

            @if(isset($kategori))
                <div class="card border-warning mt-3">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0">
                            <i class="bi bi-exclamation-triangle"></i> Informasi Kategori
                        </h6>
                    </div>
                    <div class="card-body small">
                        <p class="mb-2">
                            <strong>Jumlah Barang:</strong> {{ $kategori->barangs()->count() }}
                        </p>
                        <p class="mb-0 text-muted">
                            Terdapat {{ $kategori->barangs()->count() }} barang dalam kategori ini.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
