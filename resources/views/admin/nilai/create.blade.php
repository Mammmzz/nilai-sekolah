@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Modern Header Section -->
    <div class="dashboard-header mb-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="header-content">
                    <div class="greeting-section">
                        <h1 class="dashboard-title mb-2">
                            <i class="fas fa-plus-circle text-success me-3"></i>
                            Tambah Data Nilai
                        </h1>
                        <p class="dashboard-subtitle text-muted mb-3">
                            Input nilai baru untuk siswa pada mata pelajaran tertentu
                        </p>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb custom-breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home me-1"></i>Dashboard</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.nilai.index') }}">Data Nilai</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Tambah Nilai</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-4">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2 text-success"></i>
                        Form Input Nilai Siswa
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.nilai.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <!-- Siswa Selection -->
                            <div class="col-md-6 mb-4">
                                <label for="siswa_id" class="form-label fw-bold">
                                    <i class="fas fa-user me-1 text-primary"></i>
                                    Pilih Siswa <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('siswa_id') is-invalid @enderror" 
                                        id="siswa_id" name="siswa_id" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($siswaList as $siswa)
                                        <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                            {{ $siswa->nama }} - {{ $siswa->nis }} ({{ $siswa->kelas }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('siswa_id')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Mata Pelajaran Selection -->
                            <div class="col-md-6 mb-4">
                                <label for="mapel_id" class="form-label fw-bold">
                                    <i class="fas fa-book me-1 text-info"></i>
                                    Mata Pelajaran <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('mapel_id') is-invalid @enderror" 
                                        id="mapel_id" name="mapel_id" required>
                                    <option value="">-- Pilih Mata Pelajaran --</option>
                                    @foreach($mapelList as $mapel)
                                        <option value="{{ $mapel->id }}" {{ old('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                            {{ $mapel->nama_mapel }} ({{ $mapel->guru->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('mapel_id')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Nilai Input -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="nilai" class="form-label fw-bold">
                                    <i class="fas fa-star me-1 text-warning"></i>
                                    Nilai <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       class="form-control @error('nilai') is-invalid @enderror" 
                                       id="nilai" name="nilai" 
                                       value="{{ old('nilai') }}" 
                                       min="0" max="100" 
                                       placeholder="Masukkan nilai (0-100)" required>
                                @error('nilai')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle me-1"></i>Nilai harus antara 0-100
                                </small>
                            </div>

                            <!-- Grade Preview -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-medal me-1 text-success"></i>
                                    Grade Otomatis
                                </label>
                                <div class="form-control bg-light" id="grade-preview">
                                    <span class="badge bg-secondary">Masukkan nilai terlebih dahulu</span>
                                </div>
                                <small class="form-text text-muted">
                                    A: 85-100 | B: 70-84 | C: 60-69 | D: 0-59
                                </small>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <hr class="my-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.nilai.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
                            </a>
                            <div>
                                <button type="reset" class="btn btn-outline-secondary me-2">
                                    <i class="fas fa-undo me-2"></i>Reset Form
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-2"></i>Simpan Data Nilai
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Grade Preview -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nilaiInput = document.getElementById('nilai');
    const gradePreview = document.getElementById('grade-preview');
    
    nilaiInput.addEventListener('input', function() {
        const nilai = parseInt(this.value);
        let gradeText = '';
        let badgeClass = '';
        
        if (isNaN(nilai) || nilai === '') {
            gradeText = 'Masukkan nilai terlebih dahulu';
            badgeClass = 'bg-secondary';
        } else if (nilai >= 85) {
            gradeText = 'A (Sangat Baik)';
            badgeClass = 'bg-success';
        } else if (nilai >= 70) {
            gradeText = 'B (Baik)';
            badgeClass = 'bg-primary';
        } else if (nilai >= 60) {
            gradeText = 'C (Cukup)';
            badgeClass = 'bg-warning';
        } else if (nilai >= 0) {
            gradeText = 'D (Kurang)';
            badgeClass = 'bg-danger';
        } else {
            gradeText = 'Nilai tidak valid';
            badgeClass = 'bg-dark';
        }
        
        gradePreview.innerHTML = `<span class="badge ${badgeClass}">${gradeText}</span>`;
    });
});
</script>
@endsection
