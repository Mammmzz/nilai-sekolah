@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-clipboard-list me-2"></i>Kelola Nilai Siswa
            </h1>
            <p class="mb-0 text-muted">Kelola nilai siswa untuk mata pelajaran yang Anda ajarkan</p>
        </div>
        <div>
            <a href="{{ route('guru.dashboard') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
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
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Mata Pelajaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $mapels->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Nilai Tersimpan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $nilaiData->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Rata-rata Nilai</div>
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
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Halaman</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $nilaiData->currentPage() }} / {{ $nilaiData->lastPage() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Subjects Cards -->
    @if($mapels->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <h5 class="mb-3"><i class="fas fa-book me-2"></i>Mata Pelajaran yang Anda Ajarkan</h5>
        </div>
        @foreach($mapels as $mapel)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-graduation-cap me-2"></i>{{ $mapel->nama_mapel }}
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <p class="card-text text-muted">
                        <small>
                            <i class="fas fa-users me-2"></i>
                            {{ $mapel->nilai->count() }} siswa sudah memiliki nilai
                        </small>
                    </p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('guru.nilai.by-mapel', $mapel->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye me-2"></i>Lihat & Kelola Nilai
                        </a>
                        <a href="{{ route('guru.nilai.create-by-mapel', $mapel->id) }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-plus me-2"></i>Input Nilai Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Recent Grades Table -->
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list me-2"></i>Nilai Terbaru
                </h6>
                <div class="dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('guru.nilai.index') }}">Semua Mata Pelajaran</a></li>
                        @foreach($mapels as $mapel)
                        <li><a class="dropdown-item" href="{{ route('guru.nilai.by-mapel', $mapel->id) }}">{{ $mapel->nama_mapel }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="card-body">
            @if($nilaiData->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-primary">
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width: 25%">
                                <i class="fas fa-user-graduate me-2"></i>Nama Siswa
                            </th>
                            <th style="width: 20%">
                                <i class="fas fa-book me-2"></i>Mata Pelajaran
                            </th>
                            <th style="width: 15%">
                                <i class="fas fa-star me-2"></i>Nilai
                            </th>
                            <th style="width: 15%">
                                <i class="fas fa-calendar me-2"></i>Tanggal Input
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
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                                        {{ strtoupper(substr($nilai->siswa->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $nilai->siswa->user->name }}</strong><br>
                                        <small class="text-muted">{{ $nilai->siswa->nis }} | {{ $nilai->siswa->kelas }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $nilai->mapel->nama_mapel }}</span>
                            </td>
                            <td>
                                @if($nilai->nilai >= 75)
                                    <span class="badge bg-success fs-6">{{ $nilai->nilai }}</span>
                                @elseif($nilai->nilai >= 60)
                                    <span class="badge bg-warning text-dark fs-6">{{ $nilai->nilai }}</span>
                                @else
                                    <span class="badge bg-danger fs-6">{{ $nilai->nilai }}</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $nilai->created_at->format('d/m/Y H:i') }}
                                </small>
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
                                            <strong>Mata Pelajaran:</strong> {{ $nilai->mapel->nama_mapel }}<br>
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
                <p class="text-muted">Mulai input nilai siswa untuk mata pelajaran yang Anda ajarkan.</p>
                @if($mapels->count() > 0)
                <div class="mt-3">
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-plus me-2"></i>Input Nilai
                        </button>
                        <ul class="dropdown-menu">
                            @foreach($mapels as $mapel)
                            <li>
                                <a class="dropdown-item" href="{{ route('guru.nilai.create-by-mapel', $mapel->id) }}">
                                    {{ $mapel->nama_mapel }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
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
.bg-gradient-primary {
    background: linear-gradient(180deg, #4e73df 10%, #224abe 100%) !important;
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
