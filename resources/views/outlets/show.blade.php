@extends('layouts.app')

@section('title', 'Detail Outlet - Laundry Management')

@section('page-title', 'Detail Outlet')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-store me-2"></i>Detail Outlet</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informasi Outlet</h6>
                        <p><strong>Nama Outlet:</strong> {{ $outlet->nama }}</p>
                        <p><strong>Alamat:</strong> {{ $outlet->alamat }}</p>
                        <p><strong>Telepon:</strong> {{ $outlet->tlp }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Statistik</h6>
                        <p><strong>Total Paket:</strong> {{ $outlet->pakets->count() }}</p>
                        <p><strong>Total Transaksi:</strong> {{ $outlet->transaksis->count() }}</p>
                        <p><strong>Total Member:</strong> {{ $outlet->users->count() }}</p>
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
                <p><strong>Dibuat:</strong> {{ $outlet->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Diupdate:</strong> {{ $outlet->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-arrow-left me-2"></i>Navigasi</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('outlets.index') }}" class="btn btn-secondary w-100">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Outlet
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
