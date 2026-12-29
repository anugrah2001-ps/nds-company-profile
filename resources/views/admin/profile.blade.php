@extends('layouts.admin')

@section('title', 'Profil & Ganti Password')
@section('page_title', 'Profil Administrator')

@section('content')
    <div class="row g-4">
        <!-- Info Akun -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-person-badge me-2 text-primary"></i>Informasi Akun</h6>
                <div class="mb-3">
                    <small class="text-muted d-block">Nama Lengkap</small>
                    <strong>{{ auth()->user()->name }}</strong>
                </div>
                <div class="mb-0">
                    <small class="text-muted d-block">Alamat Email</small>
                    <strong>{{ auth()->user()->email }}</strong>
                </div>
            </div>
        </div>

        <!-- Form Ganti Password -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2 text-primary"></i>Ganti Kata Sandi</h6>
                <form action="{{ route('admin.profile.password') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi Lama</label>
                        <input type="password" name="current_password"
                            class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                        <input type="password" name="new_password"
                            class="form-control @error('new_password') is-invalid @enderror" required>
                        @error('new_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="new_password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Kata Sandi
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection