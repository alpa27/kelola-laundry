@extends('layouts.app')

@section('title', 'Edit Outlet - Laundry Management')

@section('page-title', 'Edit Outlet')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Form Edit Outlet</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.outlets.update', $outlet) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Outlet <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama', $outlet->nama) }}" 
                               placeholder="Masukkan nama outlet" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                  id="alamat" name="alamat" rows="3" 
                                  placeholder="Masukkan alamat lengkap outlet" required>{{ old('alamat', $outlet->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tlp" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('tlp') is-invalid @enderror" 
                               id="tlp" name="tlp" value="{{ old('tlp', $outlet->tlp) }}" 
                               placeholder="Contoh: 021-1234567" required>
                        @error('tlp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.outlets.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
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
                        <li>Nama outlet harus unik dan mudah diingat</li>
                        <li>Alamat harus detail dan lengkap</li>
                        <li>Nomor telepon harus valid</li>
                        <li>Perubahan akan mempengaruhi semua data terkait</li>
                    </ul>
                </div>
                
                <div class="mt-3">
                    <h6>Statistik Outlet</h6>
                    <p><strong>Total User:</strong> {{ $outlet->users->count() }}</p>
                    <p><strong>Total Paket:</strong> {{ $outlet->paket->count() }}</p>
                    <p><strong>Dibuat:</strong> {{ $outlet->created_at->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
