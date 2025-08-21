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
                            <li class="breadcrumb-item text-dark"><a class="opacity-8 text-dark" href="{{ route('admin.mapel.index') }}">Data Mapel</a></li>
                            <li class="breadcrumb-item text-dark active" aria-current="page">Edit Mapel</li>
                        </ol>
                    </nav>
                    <h1 class="font-weight-bolder mb-2">Formulir Edit Mapel</h1>
                    <p class="lead text-dark opacity-8 mb-0">Perbarui data mata pelajaran di bawah ini.</p>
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

    <form action="{{ route('admin.mapel.update', $mapel) }}" method="POST" class="needs-validation" novalidate>
        @csrf
        @method('PUT')
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header p-4 bg-gradient-primary text-white">
                        <h5 class="mb-0 font-weight-bolder"><i class="fas fa-book-open me-2"></i>Informasi Mata Pelajaran</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="nama_mapel" class="form-label fw-bold">Nama Mata Pelajaran</label>
                                <input type="text" class="form-control form-control-lg" id="nama_mapel" name="nama_mapel" value="{{ old('nama_mapel', $mapel->nama_mapel) }}" placeholder="Contoh: Matematika Wajib" required>
                                <div class="invalid-feedback">Nama mata pelajaran wajib diisi.</div>
                            </div>
                        </div>
                        <div class="row">
                             <div class="col-md-12 mb-3">
                                <label for="guru_id" class="form-label fw-bold">Guru Pengampu</label>
                                <select class="form-select form-select-lg" id="guru_id" name="guru_id" required>
                                    <option value="" disabled>Pilih Guru Pengampu</option>
                                    @foreach($gurus as $guru)
                                        <option value="{{ $guru->id }}" {{ old('guru_id', $mapel->guru_id) == $guru->id ? 'selected' : '' }}>{{ $guru->name }} (NIP: {{ $guru->guru->nip ?? 'N/A' }})</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Guru pengampu wajib dipilih.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="row mt-4">
            <div class="col-xl-8 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.mapel.index') }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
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
