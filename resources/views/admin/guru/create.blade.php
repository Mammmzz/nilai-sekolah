@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-light shadow-lg border-0">
                <div class="card-body text-center p-5">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent justify-content-center mb-2 p-0">
                            <li class="breadcrumb-item text-dark"><a class="opacity-8 text-dark" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item text-dark"><a class="opacity-8 text-dark" href="{{ route('admin.guru.index') }}">Data Guru</a></li>
                            <li class="breadcrumb-item text-dark active" aria-current="page">Tambah Guru Baru</li>
                        </ol>
                    </nav>
                    <h1 class="font-weight-bolder mb-2">Formulir Guru Baru</h1>
                    <p class="lead text-dark opacity-8 mb-0">Lengkapi data di bawah ini untuk mendaftarkan guru baru.</p>
                </div>
            </div>
        </div>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong class="font-weight-bold">Terjadi Kesalahan!</strong> Mohon periksa kembali data yang Anda masukkan.
        <ul class="mt-2 mb-0 ps-4">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <form action="{{ route('admin.guru.store') }}" method="POST" class="needs-validation" novalidate>
        @csrf
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card shadow-sm mb-4">
                    <div class="card-header p-4 bg-gradient-primary text-white">
                        <h5 class="mb-0 font-weight-bolder"><i class="fas fa-id-card-alt me-2"></i>Informasi Pribadi Guru</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" class="form-control form-control-lg" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Dr. Siti Aminah" required>
                                <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nip" class="form-label fw-bold">NIP (Nomor Induk Pegawai)</label>
                                <input type="text" class="form-control form-control-lg" id="nip" name="nip" value="{{ old('nip') }}" placeholder="Contoh: 198503152010012001" required>
                                <div class="invalid-feedback">NIP wajib diisi dan harus unik.</div>
                            </div>
                        </div>
                        <div class="row">
                             <div class="col-md-6 mb-3">
                                <label for="jenis_kelamin" class="form-label fw-bold">Jenis Kelamin</label>
                                <select class="form-select form-select-lg" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                <div class="invalid-feedback">Jenis kelamin wajib dipilih.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="no_hp" class="form-label fw-bold">Nomor HP</label>
                                <input type="tel" class="form-control form-control-lg" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" required>
                                <div class="invalid-feedback">Nomor HP wajib diisi.</div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="alamat" class="form-label fw-bold">Alamat</label>
                                <textarea class="form-control form-control-lg" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap guru" required>{{ old('alamat') }}</textarea>
                                <div class="invalid-feedback">Alamat wajib diisi.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                     <div class="card-header p-4 bg-gradient-info text-white">
                        <h5 class="mb-0 font-weight-bolder"><i class="fas fa-user-shield me-2"></i>Informasi Akun</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold">Alamat Email</label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" value="{{ old('email') }}" placeholder="Contoh: siti.a@example.com" required>
                                <div class="invalid-feedback">Alamat email harus valid dan unik.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-bold">Password</label>
                                <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Minimal 8 karakter" required>
                                <div class="invalid-feedback">Password wajib diisi (minimal 8 karakter).</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="row mt-4">
            <div class="col-xl-10 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-save me-2"></i>Simpan Data Guru
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
// Bootstrap form validation
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
});
</script>
@endpush
@endsection
