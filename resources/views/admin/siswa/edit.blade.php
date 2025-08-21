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
                            <li class="breadcrumb-item text-dark"><a class="opacity-8 text-dark" href="{{ route('admin.siswa.index') }}">Data Siswa</a></li>
                            <li class="breadcrumb-item text-dark active" aria-current="page">Edit Siswa</li>
                        </ol>
                    </nav>
                    <h1 class="font-weight-bolder mb-2">Edit Data Siswa</h1>
                    <p class="lead text-dark opacity-8 mb-0">Perbarui informasi siswa <strong>{{ $siswa->nama }}</strong> sesuai kebutuhan.</p>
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

    <form action="{{ route('admin.siswa.update', $siswa) }}" method="POST" class="needs-validation" novalidate>
        @csrf
        @method('PUT')
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card shadow-sm mb-4">
                    <div class="card-header p-4 bg-gradient-primary text-white">
                        <h5 class="mb-0 font-weight-bolder"><i class="fas fa-id-card-alt me-2"></i>Informasi Pribadi Siswa</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                       id="name" name="name" 
                                       value="{{ old('name', $siswa->nama) }}" 
                                       placeholder="Contoh: Budi Santoso" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nis" class="form-label fw-bold">NIS (Nomor Induk Siswa)</label>
                                <input type="text" class="form-control form-control-lg @error('nis') is-invalid @enderror" 
                                       id="nis" name="nis" 
                                       value="{{ old('nis', $siswa->nis) }}" 
                                       placeholder="Contoh: 2024001" required>
                                @error('nis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="invalid-feedback">NIS wajib diisi dan harus unik.</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kelas" class="form-label fw-bold">Kelas</label>
                                <input type="text" class="form-control form-control-lg @error('kelas') is-invalid @enderror" 
                                       id="kelas" name="kelas" 
                                       value="{{ old('kelas', $siswa->kelas) }}" 
                                       placeholder="Contoh: 10-A" required>
                                @error('kelas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="invalid-feedback">Kelas wajib diisi.</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="alamat" class="form-label fw-bold">Alamat</label>
                                <textarea class="form-control form-control-lg @error('alamat') is-invalid @enderror" 
                                          id="alamat" name="alamat" rows="3" 
                                          placeholder="Masukkan alamat lengkap siswa" required>{{ old('alamat', $siswa->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="invalid-feedback">Alamat wajib diisi.</div>
                                @enderror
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
                                <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                       id="email" name="email" 
                                       value="{{ old('email', $siswa->user->email) }}" 
                                       placeholder="Contoh: budi.s@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="invalid-feedback">Alamat email harus valid dan unik.</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-bold">Password <small class="text-muted">(Kosongkan jika tidak ingin mengubah)</small></label>
                                <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                       id="password" name="password" 
                                       placeholder="Kosongkan jika tidak ingin mengubah">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="invalid-feedback">Password minimal 8 karakter (jika diisi).</div>
                                @enderror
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
                            <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-save me-2"></i>Perbarui Data Siswa
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
