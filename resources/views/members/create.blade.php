@extends('layouts.app')

@section('title', 'Tambah Member - Laundry Management')

@section('page-title', 'Tambah Member')

@section('content')
<!-- Header Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2" style="font-family: 'Poppins', sans-serif; font-weight: 700;">
                            <i class="fas fa-user-plus me-3"></i>Tambah Member Baru
                        </h2>
                        <p class="mb-0 opacity-90">Tambahkan member baru ke sistem laundry</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="d-flex justify-content-end">
                            <div class="text-center">
                                <div class="fs-1 mb-2">
                                    <i class="fas fa-user-friends"></i>
                                </div>
                                <small class="opacity-75">Form Member</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="fas fa-edit me-2 text-primary"></i>Form Tambah Member
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('members.store') }}" method="POST" id="memberForm">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama" class="form-label fw-semibold">
                                    <i class="fas fa-user me-2 text-primary"></i>Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama" name="nama" value="{{ old('nama') }}" 
                                       placeholder="Masukkan nama lengkap" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jenis_kelamin" class="form-label fw-semibold">
                                    <i class="fas fa-venus-mars me-2 text-primary"></i>Jenis Kelamin <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('jenis_kelamin') is-invalid @enderror" 
                                        id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat" class="form-label fw-semibold">
                            <i class="fas fa-map-marker-alt me-2 text-primary"></i>Alamat <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                  id="alamat" name="alamat" rows="3" 
                                  placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tlp" class="form-label fw-semibold">
                            <i class="fas fa-phone me-2 text-primary"></i>Nomor Telepon <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('tlp') is-invalid @enderror" 
                               id="tlp" name="tlp" value="{{ old('tlp') }}" 
                               placeholder="Contoh: 081234567890" required>
                        @error('tlp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between pt-4">
                        <a href="{{ route('members.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Member
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Information Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="fas fa-info-circle me-2 text-info"></i>Informasi
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info border-0" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); color: #1e40af;">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-lightbulb me-3 mt-1"></i>
                        <div>
                            <strong>Tips Pengisian:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Pastikan data member lengkap dan benar</li>
                                <li>Nomor telepon harus valid</li>
                                <li>Alamat harus detail untuk memudahkan pengantaran</li>
                                <li>Data yang sudah disimpan tidak dapat diubah</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="fas fa-chart-bar me-2 text-warning"></i>Statistik
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-users text-success"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Total Member</div>
                                <div class="text-muted">Akan bertambah +1</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-calendar text-primary"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Tanggal Daftar</div>
                                <div class="text-muted">{{ now()->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
$(document).ready(function() {
    // Add form validation
    $('#memberForm').on('submit', function(e) {
        var isValid = true;
        
        // Check required fields
        $(this).find('[required]').each(function() {
            if ($(this).val() === '') {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi!');
        }
    });
    
    // Real-time validation
    $('input, select, textarea').on('blur', function() {
        if ($(this).prop('required') && $(this).val() === '') {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });
});
</script>
@endsection
@endsection
