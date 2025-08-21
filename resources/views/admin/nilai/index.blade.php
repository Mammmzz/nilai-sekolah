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
                            <i class="fas fa-graduation-cap text-primary me-3"></i>
                            Kelola Data Nilai
                        </h1>
                        <p class="dashboard-subtitle text-muted mb-3">
                            Kelola semua data nilai siswa untuk setiap mata pelajaran
                        </p>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb custom-breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home me-1"></i>Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Data Nilai</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-end">
                <a href="{{ route('admin.nilai.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Tambah Nilai Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Data Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list me-2 text-primary"></i>
                        Daftar Nilai Siswa
                    </h5>
                </div>
                <div class="col-auto">
                    <span class="badge bg-primary">{{ $nilaiData->total() }} Total Data</span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if($nilaiData->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0">No</th>
                                <th class="border-0">Siswa</th>
                                <th class="border-0">NIS</th>
                                <th class="border-0">Kelas</th>
                                <th class="border-0">Mata Pelajaran</th>
                                <th class="border-0">Guru</th>
                                <th class="border-0">Nilai</th>
                                <th class="border-0">Grade</th>
                                <th class="border-0">Tanggal Input</th>
                                <th class="border-0 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($nilaiData as $key => $nilai)
                                <tr>
                                    <td class="fw-bold">{{ $nilaiData->firstItem() + $key }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $nilai->siswa->nama }}</div>
                                                <small class="text-muted">{{ $nilai->siswa->user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-info">{{ $nilai->siswa->nis }}</span></td>
                                    <td>{{ $nilai->siswa->kelas }}</td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $nilai->mapel->nama_mapel }}</div>
                                    </td>
                                    <td>{{ $nilai->mapel->guru->name }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($nilai->nilai >= 85) bg-success
                                            @elseif($nilai->nilai >= 70) bg-primary  
                                            @elseif($nilai->nilai >= 60) bg-warning
                                            @else bg-danger
                                            @endif fs-6">
                                            {{ $nilai->nilai }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($nilai->nilai >= 85)
                                            <span class="badge bg-success">A</span>
                                        @elseif($nilai->nilai >= 70)
                                            <span class="badge bg-primary">B</span>
                                        @elseif($nilai->nilai >= 60)
                                            <span class="badge bg-warning">C</span>
                                        @else
                                            <span class="badge bg-danger">D</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $nilai->created_at->format('d/m/Y H:i') }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('admin.nilai.edit', $nilai->id) }}" 
                                               class="btn btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.nilai.destroy', $nilai->id) }}" 
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data nilai ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Menampilkan {{ $nilaiData->firstItem() }} - {{ $nilaiData->lastItem() }} 
                            dari {{ $nilaiData->total() }} data
                        </div>
                        {{ $nilaiData->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum Ada Data Nilai</h4>
                    <p class="text-muted">Belum ada data nilai siswa. Silakan tambah data nilai baru.</p>
                    <a href="{{ route('admin.nilai.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Nilai Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 35px;
    height: 35px;
    font-size: 14px;
}
</style>
@endsection
