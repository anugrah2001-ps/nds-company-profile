@extends('layouts.admin')

@section('title', 'Tambah Portofolio')
@section('page_title', 'Tambah Proyek Portofolio Baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form action="{{ route('admin.portfolios.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Judul Proyek <span class="text-danger">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}"
                                class="form-control @error('title') is-invalid @enderror" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kategori Solusi <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nama Klien / Instansi</label>
                            <input type="text" name="client_name" value="{{ old('client_name') }}" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tanggal Proyek Selesai</label>
                            <input type="date" name="project_date" value="{{ old('project_date') }}" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Status Publikasi <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published (Tayang)</option>
                                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Sembunyikan)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">URL Demo Proyek (Opsional)</label>
                            <input type="url" name="project_url" value="{{ old('project_url') }}"
                                class="form-control @error('project_url') is-invalid @enderror"
                                placeholder="https://demo.nusantaradigital.co.id">
                            @error('project_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi & Spesifikasi Teknis <span class="text-danger">*</span></label>
                            <textarea name="description" rows="5"
                                class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured"
                                    {{ old('is_featured') ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="isFeatured">
                                    Jadikan Proyek Unggulan (Featured Project) di Halaman Utama
                                </label>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-between pt-3 border-top mt-4">
                            <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Proyek
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection