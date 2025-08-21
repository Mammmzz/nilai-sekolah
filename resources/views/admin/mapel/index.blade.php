@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-book me-2"></i>Data Mata Pelajaran
            </h1>
            <p class="mb-0 text-muted">Kelola data mata pelajaran sekolah</p>
        </div>
        <div>
            <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-2"></i>Tambah Mapel Baru
            </a>
        </div>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Data Table Card -->
    <div class="card shadow border-0">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Pelajaran</h6>
                </div>
                <div class="col-auto">
                    <span class="badge bg-primary">{{ $mapels->total() }} Total Mapel</span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if($mapels->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 px-4">#</th>
                                <th class="border-0">Nama Mata Pelajaran</th>
                                <th class="border-0">Guru Pengampu</th>
                                <th class="border-0 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mapels as $index => $mapel)
                                <tr>
                                    <td class="px-4 align-middle">
                                        {{ ($mapels->currentPage() - 1) * $mapels->perPage() + $index + 1 }}
                                    </td>
                                    <td class="align-middle">
                                        <h6 class="mb-0">{{ $mapel->nama_mapel }}</h6>
                                        <small class="text-muted">ID: {{ $mapel->id }}</small>
                                    </td>
                                    <td class="align-middle">
                                        @if($mapel->guru)
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-3">
                                                    <div class="avatar-initial bg-primary text-white rounded-circle">
                                                        {{ strtoupper(substr($mapel->guru->name, 0, 2)) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $mapel->guru->name }}</h6>
                                                    <small class="text-muted">{{ $mapel->guru->email }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">Belum ada guru</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.mapel.edit', $mapel) }}" 
                                               class="btn btn-sm btn-outline-primary" 
                                               data-bs-toggle="tooltip" 
                                               title="Edit Data Mapel">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $mapel->id }}" 
                                                    data-bs-toggle="tooltip" 
                                                    title="Hapus Data Mapel">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal{{ $mapel->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda yakin ingin menghapus mata pelajaran <strong>{{ $mapel->nama_mapel }}</strong>?</p>
                                                        <small class="text-danger">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                                            Tindakan ini tidak dapat dibatalkan.
                                                        </small>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <form method="POST" action="{{ route('admin.mapel.destroy', $mapel) }}" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="fas fa-trash me-1"></i>Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="card-footer bg-white border-0">
                    {{ $mapels->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-book fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-600">Belum ada data mata pelajaran</h5>
                    <p class="text-muted">Mulai tambahkan mapel untuk mengelola kurikulum</p>
                    <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Mapel Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.avatar {
    width: 40px;
    height: 40px;
}
.avatar-initial {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}
.table td {
    vertical-align: middle;
    padding: 1rem 0.75rem;
}
.btn-group .btn {
    border-radius: 0.25rem !important;
    margin-right: 2px;
}
</style>

<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
});
</script>
@endsection
