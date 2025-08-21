@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-eye me-2"></i>Detail Nilai Siswa
            </h1>
            <p class="mb-0 text-muted">
                Informasi lengkap nilai siswa <strong>{{ $nilai->siswa->user->name }}</strong>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('guru.nilai.by-mapel', $nilai->mapel->id) }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <div class="btn-group">
                <a href="{{ route('guru.nilai.edit', $nilai->id) }}" class="btn btn-warning shadow-sm">
                    <i class="fas fa-edit me-2"></i>Edit Nilai
                </a>
                <button class="btn btn-outline-danger shadow-sm" 
                        data-bs-toggle="modal" 
                        data-bs-target="#deleteModal">
                    <i class="fas fa-trash me-2"></i>Hapus
                </button>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Grade Summary Card -->
            <div class="card shadow border-0 mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-star me-2"></i>Ringkasan Nilai
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="py-3">
                                @if($nilai->nilai >= 90)
                                    <div class="display-4 text-success mb-2">{{ $nilai->nilai }}</div>
                                    <span class="badge bg-success fs-6">Sangat Baik (A)</span>
                                @elseif($nilai->nilai >= 80)
                                    <div class="display-4 text-primary mb-2">{{ $nilai->nilai }}</div>
                                    <span class="badge bg-primary fs-6">Baik (B)</span>
                                @elseif($nilai->nilai >= 75)
                                    <div class="display-4 text-info mb-2">{{ $nilai->nilai }}</div>
                                    <span class="badge bg-info fs-6">Cukup Baik (C+)</span>
                                @elseif($nilai->nilai >= 60)
                                    <div class="display-4 text-warning mb-2">{{ $nilai->nilai }}</div>
                                    <span class="badge bg-warning text-dark fs-6">Cukup (C)</span>
                                @else
                                    <div class="display-4 text-danger mb-2">{{ $nilai->nilai }}</div>
                                    <span class="badge bg-danger fs-6">Kurang (D)</span>
                                @endif
                                <div class="small text-muted mt-2">Nilai Siswa</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="py-3">
                                <div class="display-6 text-muted mb-2">
                                    @php
                                        $averageGrade = $nilai->mapel->nilai->avg('nilai');
                                    @endphp
                                    {{ number_format($averageGrade, 1) }}
                                </div>
                                <span class="badge bg-secondary fs-6">Rata-rata Kelas</span>
                                <div class="small text-muted mt-2">
                                    @if($nilai->nilai > $averageGrade)
                                        <i class="fas fa-arrow-up text-success me-1"></i>
                                        {{ number_format($nilai->nilai - $averageGrade, 1) }} poin di atas rata-rata
                                    @elseif($nilai->nilai < $averageGrade)
                                        <i class="fas fa-arrow-down text-danger me-1"></i>
                                        {{ number_format($averageGrade - $nilai->nilai, 1) }} poin di bawah rata-rata
                                    @else
                                        <i class="fas fa-equals text-muted me-1"></i>
                                        Sama dengan rata-rata
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="py-3">
                                @php
                                    $totalStudents = $nilai->mapel->nilai->count();
                                    $betterCount = $nilai->mapel->nilai->where('nilai', '>', $nilai->nilai)->count();
                                    $ranking = $betterCount + 1;
                                @endphp
                                <div class="display-6 text-info mb-2">#{{ $ranking }}</div>
                                <span class="badge bg-info fs-6">Peringkat</span>
                                <div class="small text-muted mt-2">dari {{ $totalStudents }} siswa</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grade Progress Card -->
            <div class="card shadow border-0 mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Visualisasi Nilai
                    </h6>
                </div>
                <div class="card-body">
                    <!-- Grade Bar -->
                    <div class="mb-4">
                        <label class="form-label">Skala Nilai (0-100)</label>
                        <div class="progress" style="height: 25px;">
                            @if($nilai->nilai >= 75)
                                <div class="progress-bar bg-success" 
                                     role="progressbar" 
                                     style="width: {{ $nilai->nilai }}%"
                                     aria-valuenow="{{ $nilai->nilai }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $nilai->nilai }}%
                                </div>
                            @elseif($nilai->nilai >= 60)
                                <div class="progress-bar bg-warning" 
                                     role="progressbar" 
                                     style="width: {{ $nilai->nilai }}%"
                                     aria-valuenow="{{ $nilai->nilai }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $nilai->nilai }}%
                                </div>
                            @else
                                <div class="progress-bar bg-danger" 
                                     role="progressbar" 
                                     style="width: {{ $nilai->nilai }}%"
                                     aria-valuenow="{{ $nilai->nilai }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $nilai->nilai }}%
                                </div>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between text-muted small mt-1">
                            <span>0</span>
                            <span>25</span>
                            <span>50</span>
                            <span>75 (KKM)</span>
                            <span>100</span>
                        </div>
                    </div>

                    <!-- Grade Categories -->
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-muted mb-3">Kategori Penilaian</h6>
                            <div class="row text-center">
                                <div class="col-6 col-md-3 mb-2">
                                    <div class="p-2 {{ $nilai->nilai >= 90 ? 'bg-success text-white' : 'bg-light' }} rounded">
                                        <small class="fw-bold">A (90-100)</small><br>
                                        <small>Sangat Baik</small>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 mb-2">
                                    <div class="p-2 {{ $nilai->nilai >= 80 && $nilai->nilai < 90 ? 'bg-primary text-white' : 'bg-light' }} rounded">
                                        <small class="fw-bold">B (80-89)</small><br>
                                        <small>Baik</small>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 mb-2">
                                    <div class="p-2 {{ $nilai->nilai >= 75 && $nilai->nilai < 80 ? 'bg-info text-white' : 'bg-light' }} rounded">
                                        <small class="fw-bold">C+ (75-79)</small><br>
                                        <small>Cukup Baik</small>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 mb-2">
                                    <div class="p-2 {{ $nilai->nilai >= 60 && $nilai->nilai < 75 ? 'bg-warning text-dark' : $nilai->nilai < 60 ? 'bg-danger text-white' : 'bg-light' }} rounded">
                                        <small class="fw-bold">{{ $nilai->nilai < 60 ? 'D (<60)' : 'C (60-74)' }}</small><br>
                                        <small>{{ $nilai->nilai < 60 ? 'Kurang' : 'Cukup' }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="card shadow border-0">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-tasks me-2"></i>Aksi Tersedia
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-grid">
                                <a href="{{ route('guru.nilai.edit', $nilai->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-2"></i>Edit Nilai
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-grid">
                                <button class="btn btn-outline-primary" onclick="window.print()">
                                    <i class="fas fa-print me-2"></i>Cetak Detail
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-grid">
                                <a href="{{ route('guru.nilai.by-mapel', $nilai->mapel->id) }}" class="btn btn-outline-info">
                                    <i class="fas fa-list me-2"></i>Lihat Semua Nilai
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-grid">
                                <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                    <i class="fas fa-trash me-2"></i>Hapus Nilai
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Student Info Card -->
            <div class="card shadow border-0 mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-user me-2"></i>Informasi Siswa
                    </h6>
                </div>
                <div class="card-body text-center">
                    <div class="avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                        {{ strtoupper(substr($nilai->siswa->user->name, 0, 2)) }}
                    </div>
                    <h5 class="mb-1">{{ $nilai->siswa->user->name }}</h5>
                    <p class="text-muted mb-3">{{ $nilai->siswa->user->email }}</p>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <div class="fw-bold text-primary">{{ $nilai->siswa->nis }}</div>
                                <small class="text-muted">NIS</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-success">{{ $nilai->siswa->kelas }}</div>
                            <small class="text-muted">Kelas</small>
                        </div>
                    </div>
                    
                    <hr>
                    <div class="text-start">
                        <small class="text-muted">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            {{ $nilai->siswa->alamat }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- Subject Info Card -->
            <div class="card shadow border-0 mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-book me-2"></i>Informasi Mata Pelajaran
                    </h6>
                </div>
                <div class="card-body">
                    <h5 class="text-center mb-3">{{ $nilai->mapel->nama_mapel }}</h5>
                    
                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <div class="border-end">
                                <div class="fw-bold text-primary">{{ $nilai->mapel->nilai->count() }}</div>
                                <small class="text-muted">Siswa Dinilai</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-success">{{ number_format($nilai->mapel->nilai->avg('nilai'), 1) }}</div>
                            <small class="text-muted">Rata-rata</small>
                        </div>
                    </div>

                    <hr>
                    
                    <div class="small text-muted">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Nilai Tertinggi:</span>
                            <span class="fw-bold text-success">{{ $nilai->mapel->nilai->max('nilai') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Nilai Terendah:</span>
                            <span class="fw-bold text-danger">{{ $nilai->mapel->nilai->min('nilai') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Siswa Lulus (≥75):</span>
                            <span class="fw-bold text-info">{{ $nilai->mapel->nilai->where('nilai', '>=', 75)->count() }} siswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History Card -->
            <div class="card shadow border-0">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Riwayat
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Nilai Dibuat</h6>
                                <small class="text-muted">{{ $nilai->created_at->format('d/m/Y H:i') }}</small>
                                <p class="small mb-0">Nilai pertama kali diinput oleh guru</p>
                            </div>
                        </div>
                        @if($nilai->updated_at != $nilai->created_at)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Nilai Diubah</h6>
                                <small class="text-muted">{{ $nilai->updated_at->format('d/m/Y H:i') }}</small>
                                <p class="small mb-0">Terakhir kali nilai diperbarui</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus nilai ini?</p>
                    <div class="alert alert-warning">
                        <strong>Siswa:</strong> {{ $nilai->siswa->user->name }}<br>
                        <strong>Mata Pelajaran:</strong> {{ $nilai->mapel->nama_mapel }}<br>
                        <strong>Nilai:</strong> {{ $nilai->nilai }}
                    </div>
                    <p class="text-danger small">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Peringatan:</strong> Data yang dihapus tidak dapat dikembalikan!
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" action="{{ route('guru.nilai.destroy', $nilai->id) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-lg {
    width: 80px;
    height: 80px;
    font-size: 24px;
    font-weight: 700;
}

.timeline {
    position: relative;
    padding-left: 1.5rem;
}

.timeline-item {
    position: relative;
    margin-bottom: 1.5rem;
}

.timeline-item:not(:last-child):before {
    content: '';
    position: absolute;
    left: -1.3rem;
    top: 1.5rem;
    height: calc(100% + 1rem);
    width: 2px;
    background: #e3e6f0;
}

.timeline-marker {
    position: absolute;
    left: -1.7rem;
    top: 0.25rem;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content h6 {
    color: #5a5c69;
    font-size: 0.875rem;
}

.display-4 {
    font-size: 2.5rem;
    font-weight: 700;
}

.display-6 {
    font-size: 1.25rem;
    font-weight: 600;
}

@media print {
    .btn, .modal, .card-header { 
        display: none !important; 
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .badge {
        print-color-adjust: exact;
    }
    .bg-success, .bg-primary, .bg-info, .bg-warning, .bg-danger {
        print-color-adjust: exact;
    }
}
</style>
@endsection
