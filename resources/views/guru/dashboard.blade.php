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
                            <i class="fas fa-chalkboard-teacher text-success me-3"></i>
                            Dashboard Guru
                        </h1>
                        <p class="dashboard-subtitle text-muted mb-3">
                            Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>! 
                            <br>Kelola nilai dan materi pelajaran Anda di sini.
                        </p>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb custom-breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <i class="fas fa-home me-1"></i>Beranda
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Title -->
    <div class="section-header mb-4">
        <h3 class="section-title">
            <i class="fas fa-book-reader text-primary me-3"></i>
            Mata Pelajaran Anda
        </h3>
        <p class="section-subtitle text-muted">
            Pilih mata pelajaran untuk mengelola nilai siswa atau melihat laporan.
        </p>
    </div>

    <!-- Subject Cards -->
    <div class="row">
        @forelse ($mapels as $mapel)
            <div class="col-lg-6 col-md-6 mb-4">
                <div class="management-card management-card-primary h-100">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="card-title mb-1">
                                    <i class="fas fa-book me-2"></i>
                                    {{ $mapel->nama_mapel }}
                                </h5>
                                <p class="card-subtitle mb-0">Kurikulum Aktif</p>
                            </div>
                            <div class="card-icon">
                                <i class="fas fa-book"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <p class="card-description flex-grow-1">Kelola data nilai untuk mata pelajaran ini.</p>
                        <div class="card-actions mt-auto">
                            <div class="d-grid gap-2">
                                <a href="{{ route('guru.nilai.create-by-mapel', $mapel->id) }}" class="btn btn-primary">
                                    <i class="fas fa-edit me-2"></i>Input Nilai
                                </a>
                                <a href="{{ route('guru.nilai.by-mapel', $mapel->id) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-chart-bar me-2"></i>Lihat Laporan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center p-5">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <h4 class="font-weight-bold">Belum Ada Mata Pelajaran</h4>
                        <p class="text-muted">Anda belum ditugaskan untuk mengajar mata pelajaran apapun. <br>Silakan hubungi administrator untuk informasi lebih lanjut.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if($mapels->count() > 0)
    <!-- Quick Statistics Section -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body text-center">
                    <i class="fas fa-book fa-2x mb-3"></i>
                    <h4 class="fw-bold">{{ $mapels->count() }}</h4>
                    <p class="mb-0">Mata Pelajaran</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x mb-3"></i>
                    <h4 class="fw-bold">{{ \App\Models\Siswa::count() }}</h4>
                    <p class="mb-0">Total Siswa</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body text-center">
                    <i class="fas fa-graduation-cap fa-2x mb-3"></i>
                    <h4 class="fw-bold">{{ \App\Models\Nilai::whereHas('mapel', function($query) { $query->where('guru_id', Auth::id()); })->count() }}</h4>
                    <p class="mb-0">Nilai Diinput</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
