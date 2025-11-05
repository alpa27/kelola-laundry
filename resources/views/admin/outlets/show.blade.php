@extends('layouts.app')

@section('title', 'Detail Outlet - Laundry Management')

@section('page-title', 'Detail Outlet')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-store me-2"></i>Detail Outlet - {{ $outlet->nama }}</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Nama Outlet:</strong></td>
                                <td>{{ $outlet->nama }}</td>
                            </tr>
                            <tr>
                                <td><strong>Telepon:</strong></td>
                                <td>{{ $outlet->tlp }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Dibuat:</strong></td>
                                <td>{{ $outlet->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Terakhir Update:</strong></td>
                                <td>{{ $outlet->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Statistik Outlet</h6>
                        <div class="row">
                            <div class="col-6">
                                <div class="text-center">
                                    <h4 class="text-primary">{{ $outlet->users->count() }}</h4>
                                    <small>Total User</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <h4 class="text-success">{{ $outlet->paket->count() }}</h4>
                                    <small>Total Paket</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <h6>Alamat</h6>
                <div class="alert alert-light">
                    {{ $outlet->alamat }}
                </div>

                <div class="mt-4">
                    <a href="{{ route('admin.outlets.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <a href="{{ route('admin.outlets.edit', $outlet) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Outlet
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>User di Outlet Ini</h5>
            </div>
            <div class="card-body">
                @forelse($outlet->users as $user)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <strong>{{ $user->name }}</strong><br>
                        <small class="text-muted">{{ ucfirst($user->role) }}</small>
                    </div>
                    <span class="badge 
                        @if($user->role == 'admin') bg-danger
                        @elseif($user->role == 'kasir') bg-warning
                        @else bg-info
                        @endif">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                @empty
                <p class="text-muted">Belum ada user di outlet ini</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
