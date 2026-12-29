@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Manajemen Kategori Solusi')

@section('content')
    <div class="row g-4">
        <!-- Form Tambah Kategori Baru -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Kategori Baru</h6>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: Mobile App Development" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Kategori
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Kategori -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="mb-0 fw-bold">Daftar Kategori Tersedia</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th class="ps-4">Nama Kategori & Slug</th>
                                <th class="text-center">Jumlah Proyek</th>
                                <th class="pe-4 text-end" width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse ($categories as $cat)
                                <tr>
                                    <td class="ps-4">
                                        <strong>{{ $cat->name }}</strong><br>
                                        <code class="text-muted" style="font-size: 0.75rem;">/{{ $cat->slug }}</code>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info-subtle text-info">{{ $cat->portfolios_count }} Proyek</span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori {{ $cat->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada data kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($categories->hasPages())
                    <div class="card-footer bg-white px-4 py-3 border-top">
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection