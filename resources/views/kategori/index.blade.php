@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')
    <!-- Page Title -->
    <div class="mb-5 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="page-title">
                <i class="bi bi-tags"></i> Daftar Kategori
            </h2>
            <p class="page-subtitle">Kelola kategori produk Frozeria</p>
        </div>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary btn-lg" style="border: 3px solid #1e3a5f; padding: 0.75rem 1.5rem; font-size: 1.05rem; background-color: #2d5a8c; box-shadow: 0 4px 15px rgba(45, 90, 140, 0.35);">
            <i class="bi bi-plus-circle"></i> Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter & Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Cari Kategori</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Masukkan nama kategori..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('kategori.index') }}" class="btn btn-secondary w-50">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Kategori -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="30%">Nama Kategori</th>
                        <th width="40%">Deskripsi</th>
                        <th width="10%">Jumlah Barang</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($kategoris->count() > 0)
                        @foreach($kategoris as $index => $kategori)
                            <tr>
                                <td>{{ ($kategoris->currentPage() - 1) * $kategoris->perPage() + $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $kategori->nama }}</strong>
                                </td>
                                <td>
                                    <span class="text-muted small">
                                        {{ Str::limit($kategori->deskripsi, 50) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $kategori->barangs()->count() }} barang
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm gap-1" role="group">
                                        <a href="{{ route('kategori.edit', $kategori) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal"
                                                data-id="{{ $kategori->id }}"
                                                data-nama="{{ $kategori->nama }}"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 2.5rem; color: #d1d5db;"></i>
                                <p class="text-muted mt-3 mb-0">Tidak ada kategori yang ditemukan</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($kategoris->hasPages())
            <div class="card-footer" style="background-color: #f9fafb; border-top: 1px solid #e5e7eb;">
                {{ $kategoris->links() }}
            </div>
        @endif
    </div>
@endsection

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-bottom" style="border-bottom-color: #e5e7eb !important;">
                <h5 class="modal-title page-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus kategori "<strong id="kategoriNama"></strong>"?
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
        
        document.getElementById('kategoriNama').textContent = nama;
        document.getElementById('deleteForm').action = `/kategori/${id}`;
    });
</script>
