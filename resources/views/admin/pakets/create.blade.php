@extends('layouts.app')

@section('title', 'Tambah Paket - Laundry Management')

@section('page-title', 'Tambah Paket')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Form Tambah Paket</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pakets.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_outlet" class="form-label">Outlet <span class="text-danger">*</span></label>
                                <select class="form-select @error('id_outlet') is-invalid @enderror" 
                                        id="id_outlet" name="id_outlet" required>
                                    <option value="">Pilih Outlet</option>
                                    @foreach($outlets as $outlet)
                                        <option value="{{ $outlet->id }}" {{ old('id_outlet') == $outlet->id ? 'selected' : '' }}>
                                            {{ $outlet->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_outlet')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis Paket <span class="text-danger">*</span></label>
                                <select class="form-select @error('jenis') is-invalid @enderror" 
                                        id="jenis" name="jenis" required>
                                    <option value="">Pilih Jenis</option>
                                    <option value="kiloan" {{ old('jenis') == 'kiloan' ? 'selected' : '' }}>Kiloan</option>
                                    <option value="selimut" {{ old('jenis') == 'selimut' ? 'selected' : '' }}>Selimut</option>
                                    <option value="bed_cover" {{ old('jenis') == 'bed_cover' ? 'selected' : '' }}>Bed Cover</option>
                                    <option value="kaos" {{ old('jenis') == 'kaos' ? 'selected' : '' }}>Kaos</option>
                                    <option value="lain" {{ old('jenis') == 'lain' ? 'selected' : '' }}>Lain-lain</option>
                                </select>
                                @error('jenis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_paket" class="form-label">Nama Paket <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_paket') is-invalid @enderror" 
                               id="nama_paket" name="nama_paket" value="{{ old('nama_paket') }}" 
                               placeholder="Contoh: Cuci Kiloan Reguler" required>
                        @error('nama_paket')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                               id="harga" name="harga" value="{{ old('harga') }}" 
                               placeholder="Contoh: 5000" min="0" required>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.pakets.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Paket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Tips:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Nama paket harus jelas dan mudah dipahami</li>
                        <li>Harga dalam rupiah (tanpa titik/koma)</li>
                        <li>Pilih jenis yang sesuai dengan layanan</li>
                        <li>Paket akan tersedia untuk outlet yang dipilih</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
