@extends('layouts.app')

@section('title', 'Pengaturan Profil — Hirara\'s Coffee')
@section('page_title', 'Pengaturan Akun & Keamanan')

@section('content')
<div class="row g-4">
    <!-- User Overview Card -->
    <div class="col-lg-4">
        <div class="glass-card p-4 text-center">
            <div class="position-relative d-inline-block mb-3">
                <img src="{{ $user->foto ? asset('storage/'.$user->foto) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=D97736&color=FFF' }}" 
                     alt="Avatar" 
                     class="rounded-circle border border-warning border-2 p-1" 
                     style="width: 120px; height: 120px; object-fit: cover;">
            </div>
            <h4 class="fw-bold text-main m-0">{{ $user->name }}</h4>
            <p class="text-muted fs-6 mb-2 font-mono">{{ $user->email }}</p>
            
            @if($user->role === 'admin')
                <span class="badge badge-role-admin px-3 py-1 fs-6">⚡ Administrator</span>
            @else
                <span class="badge badge-role-kasir px-3 py-1 fs-6">☕ Kasir POS</span>
            @endif

            <hr class="border-secondary border-opacity-25 my-4">

            <div class="text-start font-mono">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-dim fs-7">Status Akun:</span>
                    <span class="text-success fw-semibold fs-7"><i class="fa-solid fa-circle-check me-1"></i>AKTIF</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-dim fs-7">Terdaftar Sejak:</span>
                    <span class="text-main fs-7">{{ $user->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile & Security Form Card -->
    <div class="col-lg-8">
        <div class="glass-card p-4">
            <h5 class="fw-bold text-amber-glow mb-4"><i class="fa-solid fa-user-pen me-2"></i>Perbarui Data Profil</h5>

            <form action="{{ route('pengaturan.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Informasi Dasar -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="name" class="form-label text-main fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control form-control-glass @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="text-danger fs-7 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label text-main fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" class="form-control form-control-glass @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="text-danger fs-7 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="foto" class="form-label text-main fw-semibold">Ganti Foto Profil (Opsional)</label>
                        <input type="file" id="foto" name="foto" class="form-control form-control-glass @error('foto') is-invalid @enderror" accept="image/*">
                        <small class="text-dim fs-7 font-mono">Format: JPG, PNG, WEBP (Maksimal 2MB)</small>
                        @error('foto')
                            <div class="text-danger fs-7 mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="border-secondary border-opacity-25 my-4">

                <!-- Keamanan Password -->
                <h5 class="fw-bold text-amber-glow mb-3"><i class="fa-solid fa-shield-halved me-2"></i>Ubah Kata Sandi (Opsional)</h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <label for="current_password" class="form-label text-main fw-semibold">Kata Sandi Saat Ini</label>
                        <input type="password" id="current_password" name="current_password" class="form-control form-control-glass @error('current_password') is-invalid @enderror" placeholder="Wajib diisi jika ingin mengubah password">
                        @error('current_password')
                            <div class="text-danger fs-7 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="new_password" class="form-label text-main fw-semibold">Kata Sandi Baru</label>
                        <input type="password" id="new_password" name="new_password" class="form-control form-control-glass @error('new_password') is-invalid @enderror" placeholder="Minimal 6 karakter">
                        @error('new_password')
                            <div class="text-danger fs-7 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="new_password_confirmation" class="form-label text-main fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control form-control-glass" placeholder="Ulangi kata sandi baru">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-amber py-2 px-4 fw-bold">
                        <i class="fa-solid fa-save me-2"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
