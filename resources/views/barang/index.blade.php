@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-5">
        <div class="col-md-8">
            <h2 class="page-title">
                <i class="bi bi-box2-heart"></i> Daftar Barang
            </h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('barang.create') }}" class="btn btn-primary" style="border: 3px solid #1e3a5f; padding: 0.75rem 1.5rem; font-size: 1.05rem; background-color: #2d5a8c; box-shadow: 0 4px 15px rgba(45, 90, 140, 0.35);">
                <i class="bi bi-plus-circle"></i> Tambah Barang
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('barang.index') }}" class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Cari Barang</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Nama barang..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Filter Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        @foreach(\App\Models\Kategori::all() as $kategori)
                            <option value="{{ $kategori->id }}" 
                                    {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 25%">Nama Barang</th>
                            <th style="width: 15%">Kategori</th>
                            <th style="width: 10%">Satuan</th>
                            <th style="width: 10%">Stok</th>
                            <th style="width: 15%">Harga Jual</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangs as $barang)
                            <tr>
                                <td>{{ ($barangs->currentPage() - 1) * $barangs->perPage() + $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $barang->nama }}</strong>
                                    @if($barang->jumlah_stok == 0)
                                        <span class="badge bg-danger ms-2">Habis</span>
                                    @elseif($barang->jumlah_stok <= $barang->stok_minimum)
                                        <span class="badge bg-warning ms-2">Menipis</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $barang->kategori->nama ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>{{ $barang->satuan }}</td>
                                <td>
                                    @if($barang->jumlah_stok == 0)
                                        <span class="badge bg-danger">
                                            {{ $barang->jumlah_stok }} {{ $barang->satuan }}
                                        </span>
                                    @elseif($barang->jumlah_stok <= $barang->stok_minimum)
                                        <span class="badge bg-warning">
                                            {{ $barang->jumlah_stok }} {{ $barang->satuan }}
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            {{ $barang->jumlah_stok }} {{ $barang->satuan }}
                                        </span>
                                    @endif
                                </td>
                                <td>Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('barang.show', $barang->id) }}" 
                                       class="btn btn-sm btn-info"
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('barang.edit', $barang->id) }}" 
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal"
                                            data-id="{{ $barang->id }}"
                                            data-nama="{{ $barang->nama }}"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox" style="font-size: 2.5rem; color: #d1d5db;"></i>
                                    <p class="text-muted mt-3 mb-0">Tidak ada barang ditemukan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($barangs->hasPages())
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        {{-- Previous Page Link --}}
                        @if ($barangs->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">← Sebelumnya</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $barangs->previousPageUrl() }}">← Sebelumnya</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($barangs->getUrlRange(1, $barangs->lastPage()) as $page => $url)
                            @if ($page == $barangs->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($barangs->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $barangs->nextPageUrl() }}">Selanjutnya →</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">Selanjutnya →</span>
                            </li>
                        @endif
                    </ul>
                </nav>
            @endif
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-bottom" style="border-bottom-color: #e5e7eb !important;">
                <h5 class="modal-title page-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus barang "<strong id="barangNama"></strong>"?
            </div>
            <div class="modal-footer border-top" style="border-top-color: #e5e7eb !important;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nama = button.getAttribute('data-nama');
        
        document.getElementById('barangNama').textContent = nama;
        document.getElementById('deleteForm').action = `/barang/${id}`;
    });
</script>
@endsection
