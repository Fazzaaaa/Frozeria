@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Page Title -->
    <div class="mb-5">
        <h1 class="page-title">
            <i class="bi bi-speedometer2"></i> Dashboard
        </h1>
        <p class="page-subtitle">Selamat datang di Frozeria Stock</p>
    </div>

    <!-- Stat Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card stat-card stat-card-1">
                <div class="card-body text-center py-4">
                    <div class="stat-number">{{ $totalBarang }}</div>
                    <div class="stat-label">Total Barang</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card stat-card-2">
                <div class="card-body text-center py-4">
                    <div class="stat-number">{{ $totalKategori }}</div>
                    <div class="stat-label">Total Kategori</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card stat-card-3">
                <div class="card-body text-center py-4">
                    <div class="stat-number">{{ $stokMenipis }}</div>
                    <div class="stat-label">Stok Menipis</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card stat-card-4">
                <div class="card-body text-center py-4">
                    <div class="stat-number">{{ $stokHabis }}</div>
                    <div class="stat-label">Stok Habis</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">
                <i class="bi bi-funnel"></i> Filter & Pencarian Cepat
            </h5>
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Cari Nama Barang</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Masukkan nama barang..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Filter Kategori</label>
                    <select name="kategori_id" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" 
                                    @if(request('kategori_id') == $kat->id) selected @endif>
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Barang -->
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">
                <i class="bi bi-table"></i> Daftar Barang
            </h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama Barang</th>
                        <th width="15%">Kategori</th>
                        <th width="10%">Satuan</th>
                        <th width="10%">Stok</th>
                        <th width="15%">Harga Jual</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($barangs->count() > 0)
                        @foreach($barangs as $index => $barang)
                            <tr>
                                <td>{{ ($barangs->currentPage() - 1) * $barangs->perPage() + $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $barang->nama }}</strong>
                                    @if($barang->jumlah_stok == 0)
                                        <br><span class="badge bg-danger">Stok Habis</span>
                                    @elseif($barang->jumlah_stok < 20)
                                        <br><span class="badge bg-warning">Stok Menipis</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $barang->kategori->nama }}</span>
                                </td>
                                <td>{{ $barang->satuan }}</td>
                                <td>
                                    <strong class="@if($barang->jumlah_stok == 0) text-danger @elseif($barang->jumlah_stok < 20) text-warning @else text-success @endif">
                                        {{ $barang->jumlah_stok }}
                                    </strong>
                                </td>
                                <td>Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('barang.show', $barang) }}" 
                                           class="btn btn-info btn-action" title="Lihat Detail">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        <a href="{{ route('barang.edit', $barang) }}" 
                                           class="btn btn-warning btn-action" title="Edit">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <button type="button" class="btn btn-danger btn-action" 
                                                onclick="konfirmasiHapus('{{ route('barang.destroy', $barang) }}', '{{ $barang->nama }}')" 
                                                title="Hapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox"></i> Tidak ada barang yang ditemukan
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($barangs->hasPages())
            <nav aria-label="Page navigation" class="mt-3">
                <ul class="pagination pagination-sm justify-content-center">
                    {{-- Previous Page Link --}}
                    @if ($barangs->onFirstPage())
                        <li class="page-item disabled"><span class="page-link">&laquo; Sebelumnya</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $barangs->previousPageUrl() }}">&laquo; Sebelumnya</a></li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($barangs->getUrlRange(1, $barangs->lastPage()) as $page => $url)
                        @if ($page == $barangs->currentPage())
                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($barangs->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $barangs->nextPageUrl() }}">Selanjutnya &raquo;</a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link">Selanjutnya &raquo;</span></li>
                    @endif
                </ul>
            </nav>
        @endif
    </div>
@endsection
