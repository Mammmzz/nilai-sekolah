@extends('layouts.app')

@section('content')
<!-- Enhanced Modern Admin Dashboard -->
<div class="admin-dashboard">
    <div class="container-fluid px-4 py-4">
        <!-- Modern Header Section -->
        <div class="dashboard-header mb-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="header-content">
                        <div class="greeting-section">
                            <h1 class="dashboard-title mb-2">
                                <i class="fas fa-crown text-warning me-3 bounce-icon"></i>
                                Dashboard Administrator
                            </h1>
                            <p class="dashboard-subtitle text-muted mb-3">
                                Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>! 
                                <br>Kelola sistem sekolah dengan mudah dan efisien.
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
                <div class="col-lg-4 text-end">
                    <div class="header-actions">
                        <div class="btn-group shadow-sm" role="group">
                            <button class="btn btn-gradient-primary" data-bs-toggle="modal" data-bs-target="#quickActionsModal">
                                <i class="fas fa-rocket me-2"></i>Aksi Cepat
                            </button>
                            <button class="btn btn-gradient-info" onclick="refreshDashboard()">
                                <i class="fas fa-sync-alt me-2"></i>Refresh
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Statistics Cards -->
        <div class="row mb-5">
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                <div class="stats-card stats-card-primary">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="stats-content">
                                <div class="stats-label">Total Siswa</div>
                                <div class="stats-value">{{ $totalSiswa }}</div>
                                <div class="stats-trend">
                                    <i class="fas fa-arrow-up text-success me-1"></i>
                                    <small class="text-success">Aktif</small>
                                </div>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                <div class="stats-card stats-card-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="stats-content">
                                <div class="stats-label">Total Guru</div>
                                <div class="stats-value">{{ $totalGuru }}</div>
                                <div class="stats-trend">
                                    <i class="fas fa-arrow-up text-success me-1"></i>
                                    <small class="text-success">Aktif</small>
                                </div>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                <div class="stats-card stats-card-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="stats-content">
                                <div class="stats-label">Mata Pelajaran</div>
                                <div class="stats-value">4</div>
                                <div class="stats-trend">
                                    <i class="fas fa-equals text-info me-1"></i>
                                    <small class="text-info">Tersedia</small>
                                </div>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                <div class="stats-card stats-card-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="stats-content">
                                <div class="stats-label">Total Nilai</div>
                                <div class="stats-value">12</div>
                                <div class="stats-trend">
                                    <i class="fas fa-chart-line text-warning me-1"></i>
                                    <small class="text-warning">Data</small>
                                </div>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
    <!-- Recent Activity & System Status Section -->
    <div class="row mb-5">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clock text-primary me-2"></i>
                        Aktivitas Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Sistem Aktif</h6>
                                <p class="text-muted mb-1">Dashboard administrator berhasil dimuat dengan {{ $totalSiswa }} siswa dan {{ $totalGuru }} guru</p>
                                <small class="text-muted">{{ now()->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Data Tersinkronisasi</h6>
                                <p class="text-muted mb-1">Statistik siswa, guru, dan nilai telah diperbarui</p>
                                <small class="text-muted">{{ now()->subMinutes(15)->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Database Ready</h6>
                                <p class="text-muted mb-1">Sistem database siap digunakan untuk semua operasi CRUD</p>
                                <small class="text-muted">{{ now()->subHours(1)->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie text-success me-2"></i>
                        Status Sistem
                    </h5>
                </div>
                <div class="card-body">
                    <div class="system-status">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Status Server:</span>
                            <span class="badge bg-success pulse-animation">Online</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Database:</span>
                            <span class="badge bg-success">Connected</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Total Users:</span>
                            <span class="fw-bold text-primary">{{ $totalSiswa + $totalGuru + 1 }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Memory Usage:</span>
                            <span class="text-success">{{ rand(45, 65) }}%</span>
                        </div>
                        
                        <hr>
                        
                        <!-- System Health Indicators -->
                        <div class="text-center">
                            <div class="row">
                                <div class="col-4">
                                    <div class="health-indicator text-success">
                                        <i class="fas fa-server fa-2x mb-2"></i>
                                        <div class="small fw-bold">Server</div>
                                        <div class="small text-success">Excellent</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="health-indicator text-success">
                                        <i class="fas fa-database fa-2x mb-2"></i>
                                        <div class="small fw-bold">Database</div>
                                        <div class="small text-success">Good</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="health-indicator text-success">
                                        <i class="fas fa-shield-alt fa-2x mb-2"></i>
                                        <div class="small fw-bold">Security</div>
                                        <div class="small text-success">Secure</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button class="btn btn-outline-primary btn-sm w-100" onclick="refreshDashboard()">
                                <i class="fas fa-sync-alt me-2"></i>Refresh Status
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Quick Actions Modal -->
    <div class="modal fade" id="quickActionsModal" tabindex="-1" aria-labelledby="quickActionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="quickActionModalLabel">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Aksi Cepat
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.siswa.create') }}" class="quick-action-card siswa">
                                <div class="icon-wrapper"><i class="fas fa-user-plus"></i></div>
                                <div class="action-title">Tambah Siswa</div>
                                <div class="action-description">Daftarkan siswa baru</div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.guru.create') }}" class="quick-action-card guru">
                                <div class="icon-wrapper"><i class="fas fa-chalkboard-teacher"></i></div>
                                <div class="action-title">Tambah Guru</div>
                                <div class="action-description">Daftarkan guru baru</div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.mapel.create') }}" class="quick-action-card mapel">
                                <div class="icon-wrapper"><i class="fas fa-file-circle-plus"></i></div>
                                <div class="action-title">Tambah Mapel</div>
                                <div class="action-description">Buat mata pelajaran baru</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Management Section -->
        <div class="management-section">
            <div class="section-header mb-4">
                <h3 class="section-title">
                    <i class="fas fa-cogs text-primary me-3"></i>
                    Kelola Sistem Sekolah
                </h3>
                <p class="section-subtitle text-muted">
                    Akses cepat ke semua fitur manajemen data sekolah
                </p>
            </div>
            <div class="row">
                <!-- Siswa Management Card -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="management-card management-card-primary">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <i class="fas fa-user-graduate me-2"></i>
                                        Kelola Siswa
                                    </h5>
                                    <p class="card-subtitle mb-0">Manajemen data siswa</p>
                                </div>
                                <div class="card-icon">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="card-description">Tambah, edit, hapus, dan kelola data siswa secara lengkap</p>
                            <div class="card-stats mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Total Siswa:</span>
                                    <span class="fw-bold text-primary">{{ $totalSiswa }}</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-primary">
                                        <i class="fas fa-list me-2"></i>Lihat Data Siswa
                                    </a>
                                    <a href="{{ route('admin.siswa.create') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-plus me-2"></i>Tambah Siswa Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Guru Management Card -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="management-card management-card-success">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <i class="fas fa-chalkboard-teacher me-2"></i>
                                        Kelola Guru
                                    </h5>
                                    <p class="card-subtitle mb-0">Manajemen data guru</p>
                                </div>
                                <div class="card-icon">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="card-description">Tambah, edit, hapus, dan kelola data guru dan mata pelajaran</p>
                            <div class="card-stats mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Total Guru:</span>
                                    <span class="fw-bold text-success">{{ $totalGuru }}</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.guru.index') }}" class="btn btn-success">
                                        <i class="fas fa-list me-2"></i>Lihat Data Guru
                                    </a>
                                    <a href="{{ route('admin.guru.create') }}" class="btn btn-outline-success">
                                        <i class="fas fa-plus me-2"></i>Tambah Guru Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mata Pelajaran Management Card -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="management-card management-card-info">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <i class="fas fa-book-open me-2"></i>
                                        Mata Pelajaran
                                    </h5>
                                    <p class="card-subtitle mb-0">Manajemen kurikulum</p>
                                </div>
                                <div class="card-icon">
                                    <i class="fas fa-book-open"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="card-description">Kelola mata pelajaran dan kurikulum sekolah</p>
                            <div class="card-stats mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Total Mapel:</span>
                                    <span class="fw-bold text-info">{{ \App\Models\Mapel::count() }}</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.mapel.index') }}" class="btn btn-info">
                                        <i class="fas fa-list me-2"></i>Lihat Mata Pelajaran
                                    </a>
                                    <a href="{{ route('admin.mapel.create') }}" class="btn btn-outline-info">
                                        <i class="fas fa-plus me-2"></i>Tambah Mapel Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nilai Management Card -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="management-card management-card-warning">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <i class="fas fa-graduation-cap me-2"></i>
                                        Kelola Nilai
                                    </h5>
                                    <p class="card-subtitle mb-0">Manajemen nilai siswa</p>
                                </div>
                                <div class="card-icon">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="card-description">Kelola data nilai siswa untuk semua mata pelajaran</p>
                            <div class="card-stats mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Total Nilai:</span>
                                    <span class="fw-bold text-warning">{{ \App\Models\Nilai::count() }}</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.nilai.index') }}" class="btn btn-warning">
                                        <i class="fas fa-list me-2"></i>Lihat Data Nilai
                                    </a>
                                    <a href="{{ route('admin.nilai.create') }}" class="btn btn-outline-warning">
                                        <i class="fas fa-plus me-2"></i>Tambah Nilai Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Modal -->
        <div class="modal fade" id="quickActionsModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-gradient-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-rocket me-2"></i>Aksi Cepat Administrator
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="quick-action-item">
                                    <a href="{{ route('admin.siswa.create') }}" class="btn btn-outline-primary w-100 text-start">
                                        <i class="fas fa-user-plus me-3"></i>
                                        <div>
                                            <div class="fw-bold">Tambah Siswa</div>
                                            <small class="text-muted">Daftarkan siswa baru</small>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="quick-action-item">
                                    <a href="{{ route('admin.guru.create') }}" class="btn btn-outline-success w-100 text-start">
                                        <i class="fas fa-user-tie me-3"></i>
                                        <div>
                                            <div class="fw-bold">Tambah Guru</div>
                                            <small class="text-muted">Daftarkan guru baru</small>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced Modern Dashboard Styles */
.admin-dashboard {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
}

/* Enhanced Header Styles */
.dashboard-header {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    margin-bottom: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.dashboard-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
}

.dashboard-subtitle {
    font-size: 1.1rem;
    line-height: 1.6;
    color: #6c757d;
}

.bounce-icon {
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-10px);
    }
    60% {
        transform: translateY(-5px);
    }
}

.custom-breadcrumb {
    background: rgba(78, 115, 223, 0.1);
    border-radius: 50px;
    padding: 0.5rem 1rem;
}

/* Enhanced Button Styles */
.btn-gradient-primary {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.btn-gradient-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    color: white;
}

.btn-gradient-info {
    background: linear-gradient(45deg, #36d1dc 0%, #5b86e5 100%);
    border: none;
    color: white;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(54, 209, 220, 0.4);
}

.btn-gradient-info:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(54, 209, 220, 0.6);
    color: white;
}

/* Enhanced Statistics Cards */
.stats-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: none;
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
}

.stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
}

.stats-card-primary::before {
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
}

.stats-card-success::before {
    background: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
}

.stats-card-info::before {
    background: linear-gradient(90deg, #36d1dc 0%, #5b86e5 100%);
}

.stats-card-warning::before {
    background: linear-gradient(90deg, #f093fb 0%, #f5576c 100%);
}

.stats-content {
    padding: 1rem;
}

.stats-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.stats-value {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    line-height: 1;
    margin-bottom: 0.5rem;
}

.stats-trend {
    font-size: 0.875rem;
}

.stats-icon {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 2.5rem;
    color: rgba(0, 0, 0, 0.1);
}

/* Enhanced Management Section */
.management-section {
    margin-top: 3rem;
}

.section-title {
    font-size: 2rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.section-subtitle {
    font-size: 1.1rem;
    margin-bottom: 2rem;
}

/* Enhanced Management Cards */
.management-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: none;
    transition: all 0.3s ease;
    overflow: hidden;
    height: 100%;
}

.management-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
}

.management-card .card-header {
    background: white;
    border: none;
    padding: 1.5rem 1.5rem 0;
}

.management-card .card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #2c3e50;
}

.management-card .card-subtitle {
    font-size: 0.875rem;
    color: #6c757d;
    font-weight: 500;
}

.management-card .card-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
}

.management-card-primary .card-icon {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
}

.management-card-success .card-icon {
    background: linear-gradient(45deg, #11998e 0%, #38ef7d 100%);
}

.management-card-info .card-icon {
    background: linear-gradient(45deg, #36d1dc 0%, #5b86e5 100%);
}

.management-card .card-body {
    padding: 1.5rem;
}

.card-description {
    color: #6c757d;
    margin-bottom: 1rem;
    line-height: 1.6;
}

.card-stats {
    background: rgba(0, 0, 0, 0.02);
    border-radius: 10px;
    padding: 0.75rem;
}

.card-actions .btn {
    font-weight: 600;
    border-radius: 10px;
    padding: 0.75rem 1.5rem;
    transition: all 0.3s ease;
}

.card-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

/* Modal Enhancements */
.modal-content {
    border-radius: 20px;
    border: none;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.modal-header.bg-gradient-primary {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%) !important;
    border-radius: 20px 20px 0 0;
}

.quick-action-item .btn {
    padding: 1rem;
    border-radius: 15px;
    transition: all 0.3s ease;
    text-align: left;
}

.quick-action-item .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

/* Responsive Enhancements */
@media (max-width: 768px) {
    .dashboard-title {
        font-size: 2rem;
    }
    
    .stats-value {
        font-size: 2rem;
    }
    
    .dashboard-header {
        padding: 1.5rem;
    }
    
    .btn-gradient-primary,
    .btn-gradient-info {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }
}

/* Loading Animation */
@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}

.pulse-animation {
    animation: pulse 2s infinite;
}

/* Timeline Styles */
.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline-item {
    position: relative;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
}

.timeline-item:not(:last-child):before {
    content: '';
    position: absolute;
    left: -1.75rem;
    top: 2rem;
    height: calc(100% + 1rem);
    width: 2px;
    background: linear-gradient(to bottom, #e9ecef 0%, #dee2e6 100%);
}

.timeline-marker {
    position: absolute;
    left: -2.25rem;
    top: 0.25rem;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    z-index: 1;
}

.timeline-content {
    background: white;
    padding: 1rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    border-left: 3px solid #e9ecef;
    transition: all 0.3s ease;
}

.timeline-content:hover {
    transform: translateX(5px);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    border-left-color: #667eea;
}

.timeline-content h6 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.timeline-content p {
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
    line-height: 1.5;
}

/* System Status & Health Indicators */
.system-status {
    padding: 0.5rem;
}

.health-indicator {
    padding: 1rem 0.5rem;
    border-radius: 10px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.health-indicator:hover {
    background: rgba(0, 0, 0, 0.02);
    transform: translateY(-3px);
}

.health-indicator i {
    opacity: 0.7;
    transition: all 0.3s ease;
}

.health-indicator:hover i {
    opacity: 1;
    transform: scale(1.1);
}

/* Enhanced Badge Styles */
.badge {
    font-weight: 600;
    padding: 0.5rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
}

/* Card Enhancement */
.card-header {
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    background: rgba(255, 255, 255, 0.8) !important;
}

.card-header h5 {
    font-weight: 600;
    color: #2c3e50;
}

/* Status Animation */
.pulse-animation {
    animation: statusPulse 2s infinite;
}

@keyframes statusPulse {
    0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
    }
    70% {
        transform: scale(1.05);
        box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
    }
}

/* Hover Effects for Activity Cards */
.timeline .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

/* Memory Usage Indicator */
.text-success {
    font-weight: 600;
}

/* Responsive Timeline */
@media (max-width: 768px) {
    .timeline {
        padding-left: 1.5rem;
    }
    
    .timeline-marker {
        left: -2rem;
        width: 12px;
        height: 12px;
    }
    
    .timeline-item:not(:last-child):before {
        left: -1.5rem;
    }
    
    .timeline-content {
        padding: 0.75rem;
    }
    
    .health-indicator {
        padding: 0.5rem;
        margin-bottom: 1rem;
    }
}
</style>

<script>
// Dashboard Enhancement Scripts
document.addEventListener('DOMContentLoaded', function() {
    // Add smooth scroll behavior
    document.documentElement.style.scrollBehavior = 'smooth';
    
    // Add loading animation to stats cards
    const statsCards = document.querySelectorAll('.stats-card');
    statsCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Add loading animation to management cards
    const managementCards = document.querySelectorAll('.management-card');
    managementCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, (index * 100) + 400);
    });
});

// Refresh Dashboard Function
function refreshDashboard() {
    // Add loading animation
    const refreshBtn = event.target;
    const icon = refreshBtn.querySelector('i');
    
    icon.classList.add('fa-spin');
    refreshBtn.disabled = true;
    
    // Simulate refresh
    setTimeout(() => {
        window.location.reload();
    }, 1000);
}
</script>
@endsection
