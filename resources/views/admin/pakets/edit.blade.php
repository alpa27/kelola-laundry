@extends('layouts.app')

@section('title', 'Edit Paket - Laundry Management')

@section('page-title', 'Edit Paket')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Form Edit Paket</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pakets.update', $paket) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_outlet" class="form-label">Outlet <span class="text-danger">*</span></label>
                                <select class="form-select @error('id_outlet') is-invalid @enderror" 
                                        id="id_outlet" name="id_outlet" required>
                                    <option value="">Pilih Outlet</option>
                                    @foreach($outlets as $outlet)
                                        <option value="{{ $outlet->id }}" {{ old('id_outlet', $paket->id_outlet) == $outlet->id ? 'selected' : '' }}>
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
                                    <option value="kiloan" {{ old('jenis', $paket->jenis) == 'kiloan' ? 'selected' : '' }}>Kiloan</option>
                                    <option value="selimut" {{ old('jenis', $paket->jenis) == 'selimut' ? 'selected' : '' }}>Selimut</option>
                                    <option value="bed_cover" {{ old('jenis', $paket->jenis) == 'bed_cover' ? 'selected' : '' }}>Bed Cover</option>
                                    <option value="kaos" {{ old('jenis', $paket->jenis) == 'kaos' ? 'selected' : '' }}>Kaos</option>
                                    <option value="lain" {{ old('jenis', $paket->jenis) == 'lain' ? 'selected' : '' }}>Lain-lain</option>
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
                               id="nama_paket" name="nama_paket" value="{{ old('nama_paket', $paket->nama_paket) }}" required>
                        @error('nama_paket')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                               id="harga" name="harga" value="{{ old('harga', $paket->harga) }}" min="0" required>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.pakets.index') }}" class="btn btn-secondary">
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
</div>
@endsection
