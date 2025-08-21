@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit me-2"></i>Edit Nilai Siswa
            </h1>
            <p class="mb-0 text-muted">
                Ubah nilai untuk <strong>{{ $nilai->siswa->user->name }}</strong> pada mata pelajaran <strong>{{ $nilai->mapel->nama_mapel }}</strong>
            </p>
        </div>
        <div>
            <a href="{{ route('guru.nilai.by-mapel', $nilai->mapel->id) }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 col-md-10 mx-auto">
            <!-- Student & Subject Info Card -->
            <div class="card shadow border-0 mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Data
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Informasi Siswa</h6>
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                                    {{ strtoupper(substr($nilai->siswa->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <strong>{{ $nilai->siswa->user->name }}</strong><br>
                                    <small class="text-muted">{{ $nilai->siswa->nis }} | {{ $nilai->siswa->kelas }}</small><br>
                                    <small class="text-muted">{{ $nilai->siswa->user->email }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Informasi Mata Pelajaran</h6>
                            <div class="mb-3">
                                <span class="badge bg-success fs-6">{{ $nilai->mapel->nama_mapel }}</span><br>
                                <small class="text-muted">
                                    Nilai pertama kali diinput: {{ $nilai->created_at->format('d/m/Y H:i') }}<br>
                                    @if($nilai->updated_at != $nilai->created_at)
                                        Terakhir diubah: {{ $nilai->updated_at->format('d/m/Y H:i') }}
                                    @else
                                        Belum pernah diubah
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="card shadow border-0">
                <div class="card-header bg-warning text-dark">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-star me-2"></i>
                        <h6 class="mb-0">Form Edit Nilai</h6>
                    </div>
                </div>
                
                <div class="card-body">
                    <form method="POST" action="{{ route('guru.nilai.update', $nilai->id) }}" id="editNilaiForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Current Grade Display -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-light border">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="text-muted">Nilai Saat Ini</h6>
                                            <div class="d-flex align-items-center">
                                                @if($nilai->nilai >= 90)
                                                    <span class="badge bg-success fs-4 me-3">{{ $nilai->nilai }}</span>
                                                    <span class="text-success">Sangat Baik (A)</span>
                                                @elseif($nilai->nilai >= 80)
                                                    <span class="badge bg-primary fs-4 me-3">{{ $nilai->nilai }}</span>
                                                    <span class="text-primary">Baik (B)</span>
                                                @elseif($nilai->nilai >= 75)
                                                    <span class="badge bg-info fs-4 me-3">{{ $nilai->nilai }}</span>
                                                    <span class="text-info">Cukup Baik (C+)</span>
                                                @elseif($nilai->nilai >= 60)
                                                    <span class="badge bg-warning text-dark fs-4 me-3">{{ $nilai->nilai }}</span>
                                                    <span class="text-warning">Cukup (C)</span>
                                                @else
                                                    <span class="badge bg-danger fs-4 me-3">{{ $nilai->nilai }}</span>
                                                    <span class="text-danger">Kurang (D)</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-muted">Nilai Baru</h6>
                                            <div id="newGradePreview">
                                                <span class="badge bg-secondary">Ubah nilai di bawah untuk melihat preview</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- New Grade Input -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-warning border-bottom pb-2 mb-3">
                                    <i class="fas fa-edit me-2"></i>Nilai Baru
                                </h6>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nilai" class="form-label">
                                    <i class="fas fa-award me-1"></i>Nilai Baru <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" 
                                           class="form-control @error('nilai') is-invalid @enderror" 
                                           id="nilai" 
                                           name="nilai" 
                                           value="{{ old('nilai', $nilai->nilai) }}" 
                                           min="0" 
                                           max="100" 
                                           step="0.1"
                                           placeholder="0 - 100"
                                           required
                                           onchange="updateGradePreview()">
                                    <span class="input-group-text">/100</span>
                                    @error('nilai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted">Masukkan nilai antara 0 sampai 100</small>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Kategori Nilai Baru</label>
                                <div id="gradeCategory" class="form-control-plaintext">
                                    <!-- Will be updated by JavaScript -->
                                </div>
                            </div>
                        </div>

                        <!-- Grade Slider -->
                        <div class="mb-4">
                            <label class="form-label">Nilai dengan Slider</label>
                            <input type="range" 
                                   class="form-range" 
                                   id="nilaiSlider" 
                                   min="0" 
                                   max="100" 
                                   step="1" 
                                   value="{{ old('nilai', $nilai->nilai) }}"
                                   onchange="syncSliderValue()">
                            <div class="d-flex justify-content-between text-muted small">
                                <span>0</span>
                                <span>25</span>
                                <span>50</span>
                                <span>75</span>
                                <span>100</span>
                            </div>
                        </div>

                        <!-- Quick Grade Buttons -->
                        <div class="mb-4">
                            <label class="form-label">Nilai Cepat</label>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="setGrade(100)">A+ (100)</button>
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="setGrade(95)">A (95)</button>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setGrade(85)">B+ (85)</button>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setGrade(80)">B (80)</button>
                                <button type="button" class="btn btn-outline-info btn-sm" onclick="setGrade(75)">C+ (75)</button>
                                <button type="button" class="btn btn-outline-warning btn-sm" onclick="setGrade(65)">C (65)</button>
                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="setGrade(50)">D (50)</button>
                            </div>
                        </div>

                        <!-- Change Reason (Optional) -->
                        <div class="mb-4">
                            <label for="reason" class="form-label">
                                <i class="fas fa-comment me-1"></i>Alasan Perubahan <small class="text-muted">(Opsional)</small>
                            </label>
                            <textarea class="form-control" 
                                      id="reason" 
                                      rows="3" 
                                      placeholder="Masukkan alasan mengapa nilai ini diubah (opsional)"></textarea>
                            <small class="text-muted">Catatan ini hanya untuk referensi internal</small>
                        </div>

                        <!-- Form Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('guru.nilai.by-mapel', $nilai->mapel->id) }}" 
                                           class="btn btn-outline-secondary">
                                            <i class="fas fa-times me-2"></i>Batal
                                        </a>
                                        <a href="{{ route('guru.nilai.show', $nilai->id) }}" 
                                           class="btn btn-outline-info">
                                            <i class="fas fa-eye me-2"></i>Lihat Detail
                                        </a>
                                    </div>
                                    <button type="submit" class="btn btn-warning" onclick="return confirmUpdate()">
                                        <i class="fas fa-save me-2"></i>Update Nilai
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card-header.bg-warning {
    background: linear-gradient(180deg, #f6c23e 10%, #dda20a 100%) !important;
}
.card-header.bg-info {
    background: linear-gradient(180deg, #36b9cc 10%, #258391 100%) !important;
}
.form-label {
    font-weight: 600;
    color: #5a5c69;
}
.form-control:focus, .form-select:focus {
    border-color: #f6c23e;
    box-shadow: 0 0 0 0.2rem rgba(246, 194, 62, 0.25);
}
.btn-warning {
    background: linear-gradient(180deg, #f6c23e 10%, #dda20a 100%);
    border-color: #f6c23e;
    color: #212529;
}
.btn-warning:hover {
    background: linear-gradient(180deg, #e6b800 10%, #cc9a00 100%);
    border-color: #e6b800;
}
.avatar-sm {
    width: 50px;
    height: 50px;
    font-size: 18px;
    font-weight: 600;
}
.form-range::-webkit-slider-thumb {
    background: #f6c23e;
}
.form-range::-moz-range-thumb {
    background: #f6c23e;
}
</style>

<script>
// Current grade value for comparison
const currentGrade = {{ $nilai->nilai }};

// Update grade preview and category
function updateGradePreview() {
    const nilai = parseFloat(document.getElementById('nilai').value);
    const categoryDiv = document.getElementById('gradeCategory');
    const previewDiv = document.getElementById('newGradePreview');
    
    if (isNaN(nilai)) {
        categoryDiv.innerHTML = '<span class="badge bg-secondary">Masukkan nilai terlebih dahulu</span>';
        previewDiv.innerHTML = '<span class="badge bg-secondary">Masukkan nilai terlebih dahulu</span>';
        return;
    }
    
    let category, badgeClass;
    
    if (nilai >= 90) {
        category = 'Sangat Baik (A)';
        badgeClass = 'bg-success';
    } else if (nilai >= 80) {
        category = 'Baik (B)';
        badgeClass = 'bg-primary';
    } else if (nilai >= 75) {
        category = 'Cukup Baik (C+)';
        badgeClass = 'bg-info';
    } else if (nilai >= 60) {
        category = 'Cukup (C)';
        badgeClass = 'bg-warning text-dark';
    } else {
        category = 'Kurang (D)';
        badgeClass = 'bg-danger';
    }
    
    categoryDiv.innerHTML = `<span class="badge ${badgeClass} fs-6">${category}</span>`;
    
    // Show preview with comparison
    const changeIcon = nilai > currentGrade ? 
        '<i class="fas fa-arrow-up text-success me-1"></i>' : 
        nilai < currentGrade ? 
        '<i class="fas fa-arrow-down text-danger me-1"></i>' : 
        '<i class="fas fa-equals text-muted me-1"></i>';
        
    const changeText = nilai > currentGrade ? 
        `(+${(nilai - currentGrade).toFixed(1)})` : 
        nilai < currentGrade ? 
        `(${(nilai - currentGrade).toFixed(1)})` : 
        '(Tidak ada perubahan)';
    
    previewDiv.innerHTML = `
        <div class="d-flex align-items-center">
            <span class="badge ${badgeClass} fs-5 me-2">${nilai}</span>
            <span class="text-muted">${changeIcon}${changeText}</span>
        </div>
    `;
    
    // Update slider value
    document.getElementById('nilaiSlider').value = nilai;
}

// Sync slider with input
function syncSliderValue() {
    const sliderValue = document.getElementById('nilaiSlider').value;
    document.getElementById('nilai').value = sliderValue;
    updateGradePreview();
}

// Set grade quickly with buttons
function setGrade(grade) {
    document.getElementById('nilai').value = grade;
    document.getElementById('nilaiSlider').value = grade;
    updateGradePreview();
}

// Confirm update
function confirmUpdate() {
    const newValue = parseFloat(document.getElementById('nilai').value);
    const difference = Math.abs(newValue - currentGrade);
    
    if (difference > 20) {
        return confirm(`Anda akan mengubah nilai dari ${currentGrade} menjadi ${newValue}. Ini adalah perubahan yang cukup besar (${difference.toFixed(1)} poin). Apakah Anda yakin?`);
    }
    
    return confirm(`Apakah Anda yakin ingin mengubah nilai dari ${currentGrade} menjadi ${newValue}?`);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Update initial preview
    updateGradePreview();
});

// Form validation
document.getElementById('editNilaiForm').addEventListener('submit', function(e) {
    const nilai = parseFloat(document.getElementById('nilai').value);
    
    if (nilai < 0 || nilai > 100) {
        e.preventDefault();
        alert('Nilai harus berada antara 0 dan 100!');
        document.getElementById('nilai').focus();
        return false;
    }
});
</script>
@endsection
