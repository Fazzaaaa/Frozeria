@extends('layouts.app')

@section('title', isset($barang) ? 'Edit Barang' : 'Tambah Barang')

@section('content')
    <!-- Page Title -->
    <div class="mb-5">
        <h2 class="page-title">
            <i class="bi bi-box-seam"></i> 
            {{ isset($barang) ? 'Edit Barang' : 'Tambah Barang Baru' }}
        </h2>
        <p class="page-subtitle">
            {{ isset($barang) ? 'Ubah data barang yang ada' : 'Tambahkan barang baru ke sistem' }}
        </p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" id="barangForm"
                          action="{{ isset($barang) ? route('barang.update', $barang) : route('barang.store') }}">
                        @csrf
                        @if(isset($barang))
                            <input type="hidden" name="_method" value="PUT">
                        @endif

                        <!-- Foto -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto Barang</label>
                            <div class="mb-2">
                                @if(isset($barang) && $barang->foto)
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $barang->foto) }}" 
                                             alt="{{ $barang->nama }}" class="img-fluid rounded" style="max-height: 200px;">
                                    </div>
                                @else
                                    <div class="bg-light rounded p-5 mb-3" style="background: linear-gradient(135deg, #f0f4f9 0%, #e8f1f8 100%) !important; text-align: center;">
                                        <i class="bi bi-image" style="font-size: 3rem; color: #b3c4d8;"></i>
                                    </div>
                                @endif
                            </div>
                            <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" 
                                   accept="image/png,image/jpeg" id="fotoInput">
                            <small class="text-muted d-block mt-2">Format: JPG, PNG | Maks: 2MB</small>
                            @error('foto')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nama Barang -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Masukkan nama barang" 
                                   value="{{ $barang->nama ?? old('nama') }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}"
                                            @if((isset($barang) && $barang->kategori_id == $kat->id) || old('kategori_id') == $kat->id) selected @endif>
                                        {{ $kat->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Satuan & Stok -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Satuan <span class="text-danger">*</span></label>
                                <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror"
                                       placeholder="Contoh: kg, pcs, pack" 
                                       value="{{ $barang->satuan ?? old('satuan') }}" required>
                                @error('satuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jumlah Stok <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah_stok" class="form-control @error('jumlah_stok') is-invalid @enderror"
                                       placeholder="0" min="0"
                                       value="{{ $barang->jumlah_stok ?? old('jumlah_stok', 0) }}" required>
                                @error('jumlah_stok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Stok Minimum -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Stok Minimum</label>
                            <input type="number" name="stok_minimum" class="form-control @error('stok_minimum') is-invalid @enderror"
                                   placeholder="0" min="0"
                                   value="{{ $barang->stok_minimum ?? old('stok_minimum', 0) }}">
                            @error('stok_minimum')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Harga Jual (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="harga_jual" class="form-control @error('harga_jual') is-invalid @enderror"
                                       placeholder="0" min="0" step="0.01"
                                       value="{{ $barang->harga_jual ?? old('harga_jual', 0) }}" required>
                                @error('harga_jual')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Harga Beli (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="harga_beli" class="form-control @error('harga_beli') is-invalid @enderror"
                                       placeholder="0" min="0" step="0.01"
                                       value="{{ $barang->harga_beli ?? old('harga_beli', 0) }}" required>
                                @error('harga_beli')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Lokasi & Berat -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Berat / Ukuran</label>
                                <input type="text" name="berat_ukuran" class="form-control @error('berat_ukuran') is-invalid @enderror"
                                       placeholder="Contoh: 500g, 1kg, 10cm" 
                                       value="{{ $barang->berat_ukuran ?? old('berat_ukuran') }}">
                                @error('berat_ukuran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Lokasi Simpan</label>
                                <input type="text" name="lokasi_simpan" class="form-control @error('lokasi_simpan') is-invalid @enderror"
                                       placeholder="Contoh: Rak A1, Freezer 2" 
                                       value="{{ $barang->lokasi_simpan ?? old('lokasi_simpan') }}">
                                @error('lokasi_simpan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror"
                                      placeholder="Deskripsi produk..." rows="4">{{ $barang->deskripsi ?? old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> 
                                {{ isset($barang) ? 'Perbarui Barang' : 'Simpan Barang' }}
                            </button>
                            <a href="{{ route('barang.index') }}" class="btn btn-secondary">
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
                        <strong>Petunjuk Pengisian:</strong>
                    </p>
                    <ul class="small">
                        <li>Isi semua field yang ditandai (*)</li>
                        <li>Foto barang membantu identifikasi produk</li>
                        <li>Stok minimum untuk notifikasi barang habis</li>
                        <li>Lokasi simpan memudahkan pencarian barang</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Preview foto
        const fotoInput = document.getElementById('fotoInput');
        fotoInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    const preview = document.createElement('div');
                    preview.innerHTML = `<img src="${event.target.result}" class="img-fluid rounded" style="max-height: 200px;">`;
                    fotoInput.parentElement.insertBefore(preview, fotoInput);
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
