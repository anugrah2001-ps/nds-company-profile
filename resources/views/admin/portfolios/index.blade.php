@extends('layouts.admin')

@section('title', 'Kelola Portofolio')
@section('page_title', 'Manajemen Portofolio Proyek')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">Daftar Proyek Portofolio</h6>
            <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-plus-lg me-1"></i> Tambah Proyek Baru
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th class="ps-4">Nama Proyek & Klien</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th class="text-center">Status</th>
                        <th class="pe-4 text-end" width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($portfolios as $item)
                        <tr>
                            <td class="ps-4">
                                <strong>{{ $item->title }}</strong>
                                @if ($item->is_featured)
                                    <span class="badge bg-warning text-dark ms-1"><i class="bi bi-star-fill"></i> Featured</span>
                                @endif
                                <br>
                                <span class="text-muted">Klien: {{ $item->client_name ?? '-' }}</span>
                            </td>
                            <td><span class="badge bg-primary-subtle text-primary">{{ $item->category->name }}</span></td>
                            <td>{{ $item->project_date?->format('d M Y') ?? '-' }}</td>
                            <td class="text-center">
                                @if ($item->status === 'published')
                                    <span class="badge bg-success-subtle text-success">Published</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.portfolios.edit', $item->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.portfolios.destroy', $item->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus permanen portofolio {{ $item->title }}?');">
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
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data portofolio proyek.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($portfolios->hasPages())
            <div class="card-footer bg-white px-4 py-3 border-top">
                {{ $portfolios->links() }}
            </div>
        @endif
    </div>
@endsection