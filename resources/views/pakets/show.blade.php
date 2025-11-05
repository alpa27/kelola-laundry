@extends('layouts.app')

@section('title', 'Detail Paket - Laundry Management')

@section('page-title', 'Detail Paket')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-box me-2"></i>Detail Paket</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informasi Paket</h6>
                        <p><strong>Nama Paket:</strong> {{ $paket->nama_paket }}</p>
                        <p><strong>Jenis:</strong> 
                            <span class="badge bg-primary">{{ ucfirst($paket->jenis) }}</span>
                        </p>
                        <p><strong>Harga:</strong> Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Informasi Outlet</h6>
                        <p><strong>Outlet:</strong> {{ $paket->outlet->nama ?? 'N/A' }}</p>
                        <p><strong>Alamat Outlet:</strong> {{ $paket->outlet->alamat ?? 'N/A' }}</p>
                        <p><strong>Telepon Outlet:</strong> {{ $paket->outlet->tlp ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi</h5>
            </div>
            <div class="card-body">
                <p><strong>Dibuat:</strong> {{ $paket->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Diupdate:</strong> {{ $paket->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-arrow-left me-2"></i>Navigasi</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('pakets.index') }}" class="btn btn-secondary w-100">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Paket
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
