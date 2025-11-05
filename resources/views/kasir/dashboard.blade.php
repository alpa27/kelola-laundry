@extends('layouts.app')

@section('title', 'Dashboard Kasir - Laundry Management')

@section('page-title', 'Dashboard Kasir')

@section('content')
<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2" style="font-family: 'Poppins', sans-serif; font-weight: 700;">
                            <i class="fas fa-cash-register me-3"></i>Selamat Datang, {{ Auth::user()->name }}!
                        </h2>
                        <p class="mb-0 opacity-90">Kelola transaksi dan member dengan efisien</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="d-flex justify-content-end">
                            <div class="text-center">
                                <div class="fs-1 mb-2">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <small class="opacity-75">Kasir Dashboard</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number">{{ $stats['total_transaksi_hari_ini'] ?? 0 }}</div>
                        <div class="stats-label">Transaksi Hari Ini</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-arrow-up me-1"></i>
                                <span class="fw-semibold">+18%</span> dari kemarin
                            </small>
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number">{{ $stats['total_member'] ?? 0 }}</div>
                        <div class="stats-label">Total Member</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-arrow-up me-1"></i>
                                <span class="fw-semibold">+5%</span> dari bulan lalu
                            </small>
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number">{{ $stats['transaksi_belum_dibayar'] ?? 0 }}</div>
                        <div class="stats-label">Belum Dibayar</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                <span class="fw-semibold">Perlu perhatian</span>
                            </small>
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number">{{ $stats['transaksi_proses'] ?? 0 }}</div>
                        <div class="stats-label">Sedang Proses</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-cog me-1"></i>
                                <span class="fw-semibold">Dalam pengerjaan</span>
                            </small>
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Row -->
<div class="row g-4">
    <!-- Recent Transactions -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                        <i class="fas fa-clock me-2 text-primary"></i>Transaksi Terbaru
                    </h5>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye me-1"></i>Lihat Semua
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Invoice</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Member</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Status</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Dibayar</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Total</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Tanggal</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_transactions ?? [] as $transaction)
                            <tr class="border-bottom">
                                <td class="py-3 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-receipt text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $transaction->kode_invoice }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-user text-success"></i>
                                        </div>
                                        <div>{{ $transaction->member->nama ?? 'N/A' }}</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="badge rounded-pill px-3 py-2 fw-semibold
                                        @if($transaction->status == 'selesai') bg-success
                                        @elseif($transaction->status == 'diambil') bg-info
                                        @elseif($transaction->status == 'proses') bg-warning
                                        @else bg-secondary
                                        @endif">
                                        <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="badge rounded-pill px-3 py-2 fw-semibold
                                        @if($transaction->dibayar == 'dibayar') bg-success
                                        @else bg-danger
                                        @endif">
                                        <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                                        {{ ucfirst(str_replace('_', ' ', $transaction->dibayar)) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="fw-bold text-success">
                                        Rp {{ number_format($transaction->total ?? 0, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-muted">
                                    {{ $transaction->tgl ? \Carbon\Carbon::parse($transaction->tgl)->format('d/m/Y') : 'N/A' }}
                                </td>
                                <td class="py-3 px-4">
                                    <a href="{{ route('transaksi.show', $transaction->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fs-1 mb-3 d-block"></i>
                                        <h6>Belum ada transaksi</h6>
                                        <p class="mb-0">Transaksi akan muncul di sini setelah ada data</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Outlet Info & Quick Actions -->
    <div class="col-lg-4">
        <!-- Outlet Info -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="fas fa-store me-2 text-info"></i>Informasi Outlet
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                            <div class="bg-info bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-store text-info"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Nama Outlet</div>
                                <div class="text-muted">{{ Auth::user()->outlet->nama ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-map-marker-alt text-success"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Alamat</div>
                                <div class="text-muted">{{ Auth::user()->outlet->alamat ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-phone text-warning"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Telepon</div>
                                <div class="text-muted">{{ Auth::user()->outlet->tlp ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection