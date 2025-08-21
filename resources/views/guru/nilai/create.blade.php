@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus-circle me-2"></i>Input Nilai Baru
            </h1>
            <p class="mb-0 text-muted">
                @if(isset($mapel))
                    Input nilai untuk mata pelajaran <strong>{{ $mapel->nama_mapel }}</strong>
                @else
                    Input nilai siswa untuk mata pelajaran yang Anda ajarkan
                @endif
            </p>
        </div>
        <div>
            <a href="{{ isset($mapel) ? route('guru.nilai.by-mapel', $mapel->id) : route('guru.nilai.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 col-md-10 mx-auto">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-star me-2"></i>
                        <h6 class="mb-0">Formulir Input Nilai</h6>
                    </div>
                </div>
                
                <div class="card-body">
                    <form method="POST" action="{{ route('guru.nilai.store') }}" id="nilaiForm">
                        @csrf
                        
                        <!-- Subject Selection (if not specified) -->
                        @if(!isset($mapel))
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-success border-bottom pb-2 mb-3">
                                    <i class="fas fa-book me-2"></i>Pilih Mata Pelajaran
                                </h6>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="mapel_id" class="form-label">
                                <i class="fas fa-graduation-cap me-1"></i>Mata Pelajaran <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('mapel_id') is-invalid @enderror" 
                                    id="mapel_id" 
                                    name="mapel_id" 
                                    required
                                    onchange="loadStudents()">
                                <option value="">Pilih Mata Pelajaran</option>
                                @if(isset($mapels))
                                    @foreach($mapels as $mp)
                                    <option value="{{ $mp->id }}" {{ old('mapel_id') == $mp->id ? 'selected' : '' }}>
                                        {{ $mp->nama_mapel }}
                                    </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('mapel_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @else
                        <input type="hidden" name="mapel_id" value="{{ $mapel->id }}">
                        
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Mata Pelajaran:</strong> {{ $mapel->nama_mapel }}
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Student Selection -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-success border-bottom pb-2 mb-3">
                                    <i class="fas fa-user-graduate me-2"></i>Data Siswa
                                </h6>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="siswa_id" class="form-label">
                                    <i class="fas fa-user me-1"></i>Pilih Siswa <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('siswa_id') is-invalid @enderror" 
                                        id="siswa_id" 
                                        name="siswa_id" 
                                        required>
                                    <option value="">
                                        @if(isset($mapel))
                                            Pilih Siswa ({{ $siswaList->count() }} siswa tersedia)
                                        @else
                                            Pilih mata pelajaran terlebih dahulu
                                        @endif
                                    </option>
                                    @if(isset($siswaList))
                                        @foreach($siswaList as $siswa)
                                        <option value="{{ $siswa->id }}" 
                                                {{ old('siswa_id') == $siswa->id || (request('siswa_id') == $siswa->id) ? 'selected' : '' }}
                                                data-nis="{{ $siswa->nis }}"
                                                data-kelas="{{ $siswa->kelas }}"
                                                data-email="{{ $siswa->user->email }}">
                                            {{ $siswa->user->name }} ({{ $siswa->nis }} - {{ $siswa->kelas }})
                                        </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('siswa_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                
                                <!-- Student Info Display -->
                                <div id="studentInfo" class="mt-2" style="display: none;">
                                    <div class="card bg-light">
                                        <div class="card-body py-2">
                                            <small class="text-muted">
                                                <strong>Informasi Siswa:</strong><br>
                                                <span id="studentName">-</span> | 
                                                <span id="studentNIS">-</span> | 
                                                <span id="studentKelas">-</span><br>
                                                <span id="studentEmail">-</span>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Grade Input -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-success border-bottom pb-2 mb-3">
                                    <i class="fas fa-star me-2"></i>Input Nilai
                                </h6>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nilai" class="form-label">
                                    <i class="fas fa-award me-1"></i>Nilai <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" 
                                           class="form-control @error('nilai') is-invalid @enderror" 
                                           id="nilai" 
                                           name="nilai" 
                                           value="{{ old('nilai') }}" 
                                           min="0" 
                                           max="100" 
                                           step="0.1"
                                           placeholder="0 - 100"
                                           required
                                           onchange="updateGradeCategory()">
                                    <span class="input-group-text">/100</span>
                                    @error('nilai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted">Masukkan nilai antara 0 sampai 100</small>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Kategori Nilai</label>
                                <div id="gradeCategory" class="form-control-plaintext">
                                    <span class="badge bg-secondary">Masukkan nilai terlebih dahulu</span>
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
                                   value="75"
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

                        <!-- Form Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ isset($mapel) ? route('guru.nilai.by-mapel', $mapel->id) : route('guru.nilai.index') }}" 
                                       class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i>Batal
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-2"></i>Simpan Nilai
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(!isset($mapel) && isset($siswaList) && $siswaList->count() == 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle fa-2x mb-3"></i>
                <h5>Tidak Ada Siswa yang Perlu Dinilai</h5>
                <p>Semua siswa sudah memiliki nilai untuk mata pelajaran yang dipilih, atau tidak ada mata pelajaran yang tersedia.</p>
                <a href="{{ route('guru.nilai.index') }}" class="btn btn-primary">
                    <i class="fas fa-eye me-2"></i>Lihat Semua Nilai
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.card-header.bg-success {
    background: linear-gradient(180deg, #1cc88a 10%, #169b6b 100%) !important;
}
.form-label {
    font-weight: 600;
    color: #5a5c69;
}
.form-control:focus, .form-select:focus {
    border-color: #1cc88a;
    box-shadow: 0 0 0 0.2rem rgba(28, 200, 138, 0.25);
}
.btn-success {
    background: linear-gradient(180deg, #1cc88a 10%, #169b6b 100%);
    border-color: #1cc88a;
}
.btn-success:hover {
    background: linear-gradient(180deg, #17a673 10%, #128457 100%);
    border-color: #17a673;
}
.form-range::-webkit-slider-thumb {
    background: #1cc88a;
}
.form-range::-moz-range-thumb {
    background: #1cc88a;
}
</style>

<script>
// Update grade category based on input value
function updateGradeCategory() {
    const nilai = parseFloat(document.getElementById('nilai').value);
    const categoryDiv = document.getElementById('gradeCategory');
    
    if (isNaN(nilai)) {
        categoryDiv.innerHTML = '<span class="badge bg-secondary">Masukkan nilai terlebih dahulu</span>';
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
    
    // Update slider value
    document.getElementById('nilaiSlider').value = nilai;
}

// Sync slider with input
function syncSliderValue() {
    const sliderValue = document.getElementById('nilaiSlider').value;
    document.getElementById('nilai').value = sliderValue;
    updateGradeCategory();
}

// Set grade quickly with buttons
function setGrade(grade) {
    document.getElementById('nilai').value = grade;
    document.getElementById('nilaiSlider').value = grade;
    updateGradeCategory();
}

// Show student info when selected
document.getElementById('siswa_id').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const studentInfo = document.getElementById('studentInfo');
    
    if (this.value) {
        document.getElementById('studentName').textContent = selected.textContent.split(' (')[0];
        document.getElementById('studentNIS').textContent = selected.dataset.nis;
        document.getElementById('studentKelas').textContent = selected.dataset.kelas;
        document.getElementById('studentEmail').textContent = selected.dataset.email;
        studentInfo.style.display = 'block';
    } else {
        studentInfo.style.display = 'none';
    }
});

// Load students when mapel is selected (for dynamic loading)
function loadStudents() {
    const mapelId = document.getElementById('mapel_id').value;
    const siswaSelect = document.getElementById('siswa_id');
    
    if (!mapelId) {
        siswaSelect.innerHTML = '<option value="">Pilih mata pelajaran terlebih dahulu</option>';
        return;
    }
    
    // This would typically make an AJAX call to get available students
    // For now, we'll just show a loading message
    siswaSelect.innerHTML = '<option value="">Loading...</option>';
    
    // You could implement AJAX here to load students dynamically
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Set initial slider position
    const initialValue = document.getElementById('nilai').value;
    if (initialValue) {
        document.getElementById('nilaiSlider').value = initialValue;
        updateGradeCategory();
    }
    
    // Show student info if already selected (on page reload)
    const siswaSelect = document.getElementById('siswa_id');
    if (siswaSelect.value) {
        siswaSelect.dispatchEvent(new Event('change'));
    }
});

// Form validation
document.getElementById('nilaiForm').addEventListener('submit', function(e) {
    const nilai = parseFloat(document.getElementById('nilai').value);
    
    if (nilai < 0 || nilai > 100) {
        e.preventDefault();
        alert('Nilai harus berada antara 0 dan 100!');
        document.getElementById('nilai').focus();
    }
});
</script>
@endsection
