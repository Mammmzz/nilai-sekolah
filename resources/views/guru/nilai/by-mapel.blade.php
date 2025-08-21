@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-graduation-cap me-2"></i>{{ $mapel->nama_mapel }}
            </h1>
            <p class="mb-0 text-muted">Kelola nilai siswa untuk mata pelajaran ini</p>
        </div>
        <div>
            <a href="{{ route('guru.nilai.index') }}" class="btn btn-outline-secondary shadow-sm me-2">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <a href="{{ route('guru.nilai.create-by-mapel', $mapel->id) }}" class="btn btn-success shadow-sm">
                <i class="fas fa-plus me-2"></i>Input Nilai Baru
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Siswa Sudah Dinilai</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $nilaiData->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Belum Dinilai</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $siswaWithoutGrades->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Rata-rata Nilai</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $nilaiData->count() > 0 ? number_format($nilaiData->avg('nilai'), 1) : '0.0' }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Lulus (≥75)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $nilaiData->where('nilai', '>=', 75)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-trophy fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Students without grades alert -->
    @if($siswaWithoutGrades->count() > 0)
    <div class="alert alert-warning shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Perhatian!</strong> Ada {{ $siswaWithoutGrades->count() }} siswa yang belum memiliki nilai untuk mata pelajaran ini.
            </div>
            <a href="{{ route('guru.nilai.create-by-mapel', $mapel->id) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-plus me-2"></i>Input Nilai
            </a>
        </div>
    </div>
    @endif

    <!-- Grades Table -->
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list me-2"></i>Daftar Nilai Siswa
                </h6>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-info btn-sm" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Cetak
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-filter me-2"></i>Filter Nilai
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('guru.nilai.by-mapel', $mapel->id) }}">Semua Nilai</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('guru.nilai.by-mapel', $mapel->id) }}?filter=excellent">Sangat Baik (90-100)</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.nilai.by-mapel', $mapel->id) }}?filter=good">Baik (75-89)</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.nilai.by-mapel', $mapel->id) }}?filter=fair">Cukup (60-74)</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.nilai.by-mapel', $mapel->id) }}?filter=poor">Kurang (<60)</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            @if($nilaiData->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="gradesTable">
                    <thead class="table-primary">
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width: 15%">
                                <i class="fas fa-id-card me-2"></i>NIS
                            </th>
                            <th style="width: 30%">
                                <i class="fas fa-user-graduate me-2"></i>Nama Siswa
                            </th>
                            <th style="width: 15%">
                                <i class="fas fa-school me-2"></i>Kelas
                            </th>
                            <th style="width: 15%">
                                <i class="fas fa-star me-2"></i>Nilai
                            </th>
                            <th style="width: 20%" class="text-center">
                                <i class="fas fa-cogs me-2"></i>Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($nilaiData as $index => $nilai)
                        <tr>
                            <td>{{ $nilaiData->firstItem() + $index }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $nilai->siswa->nis }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                                        {{ strtoupper(substr($nilai->siswa->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $nilai->siswa->user->name }}</strong><br>
                                        <small class="text-muted">{{ $nilai->siswa->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $nilai->siswa->kelas }}</span>
                            </td>
                            <td>
                                @if($nilai->nilai >= 90)
                                    <span class="badge bg-success fs-6">{{ $nilai->nilai }}</span>
                                    <small class="text-success d-block">Sangat Baik</small>
                                @elseif($nilai->nilai >= 75)
                                    <span class="badge bg-primary fs-6">{{ $nilai->nilai }}</span>
                                    <small class="text-primary d-block">Baik</small>
                                @elseif($nilai->nilai >= 60)
                                    <span class="badge bg-warning text-dark fs-6">{{ $nilai->nilai }}</span>
                                    <small class="text-warning d-block">Cukup</small>
                                @else
                                    <span class="badge bg-danger fs-6">{{ $nilai->nilai }}</span>
                                    <small class="text-danger d-block">Kurang</small>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('guru.nilai.show', $nilai->id) }}" 
                                       class="btn btn-outline-info" 
                                       data-bs-toggle="tooltip" 
                                       title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('guru.nilai.edit', $nilai->id) }}" 
                                       class="btn btn-outline-warning" 
                                       data-bs-toggle="tooltip" 
                                       title="Edit Nilai">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-outline-danger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal{{ $nilai->id }}"
                                            title="Hapus Nilai">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteModal{{ $nilai->id }}" tabindex="-1">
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
                                            <strong>NIS:</strong> {{ $nilai->siswa->nis }}<br>
                                            <strong>Nilai:</strong> {{ $nilai->nilai }}
                                        </div>
                                        <small class="text-muted">Data yang dihapus tidak dapat dikembalikan!</small>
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
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <small class="text-muted">
                        Menampilkan {{ $nilaiData->firstItem() ?? 0 }} sampai {{ $nilaiData->lastItem() ?? 0 }} 
                        dari {{ $nilaiData->total() }} data
                    </small>
                </div>
                <div>
                    {{ $nilaiData->links() }}
                </div>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum Ada Data Nilai</h5>
                <p class="text-muted">Belum ada siswa yang memiliki nilai untuk mata pelajaran <strong>{{ $mapel->nama_mapel }}</strong>.</p>
                <a href="{{ route('guru.nilai.create-by-mapel', $mapel->id) }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Input Nilai Pertama
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Students without grades -->
    @if($siswaWithoutGrades->count() > 0)
    <div class="card shadow mt-4">
        <div class="card-header bg-light">
            <h6 class="m-0 font-weight-bold text-warning">
                <i class="fas fa-user-times me-2"></i>Siswa yang Belum Memiliki Nilai ({{ $siswaWithoutGrades->count() }})
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($siswaWithoutGrades->take(6) as $siswa)
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="d-flex align-items-center justify-content-between p-2 border rounded">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                {{ strtoupper(substr($siswa->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <small class="fw-bold">{{ $siswa->user->name }}</small><br>
                                <small class="text-muted">{{ $siswa->nis }} | {{ $siswa->kelas }}</small>
                            </div>
                        </div>
                        <a href="{{ route('guru.nilai.create-by-mapel', $mapel->id) }}?siswa_id={{ $siswa->id }}" 
                           class="btn btn-outline-success btn-sm">
                            <i class="fas fa-plus"></i>
                        </a>
                    </div>
                </div>
                @endforeach
                @if($siswaWithoutGrades->count() > 6)
                <div class="col-12 text-center">
                    <p class="text-muted">Dan {{ $siswaWithoutGrades->count() - 6 }} siswa lainnya...</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
    font-weight: 600;
}
.table th {
    background: rgba(78, 115, 223, 0.1);
    border-color: #e3e6f0;
    font-weight: 600;
    font-size: 0.875rem;
}
.table td {
    vertical-align: middle;
    border-color: #e3e6f0;
}
.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
}

@media print {
    .btn, .dropdown, .modal { display: none !important; }
    .card-header { background: #f8f9fa !important; print-color-adjust: exact; }
    .badge { print-color-adjust: exact; }
}
</style>

<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection
