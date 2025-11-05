@extends('layouts.app')

@section('title', 'Dashboard Owner - Laundry Management')

@section('page-title', 'Dashboard Owner')

@section('content')
<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2" style="font-family: 'Poppins', sans-serif; font-weight: 700;">
                            <i class="fas fa-chart-line me-3"></i>Selamat Datang, {{ Auth::user()->name }}!
                        </h2>
                        <p class="mb-0 opacity-90">Pantau performa bisnis dan laporan keuangan</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="d-flex justify-content-end">
                            <div class="text-center">
                                <div class="fs-1 mb-2">
                                    <i class="fas fa-chart-pie"></i>
                                </div>
                                <small class="opacity-75">Owner Dashboard</small>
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
                        <div class="stats-number">{{ $stats['total_outlets'] ?? 0 }}</div>
                        <div class="stats-label">Total Outlet</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-arrow-up me-1"></i>
                                <span class="fw-semibold">+2</span> outlet aktif
                            </small>
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-store"></i>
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
                        <div class="stats-number">{{ $stats['total_transaksi_bulan_ini'] ?? 0 }}</div>
                        <div class="stats-label">Transaksi Bulan Ini</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-arrow-up me-1"></i>
                                <span class="fw-semibold">+25%</span> dari bulan lalu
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
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number">Rp {{ number_format($stats['total_pendapatan_bulan_ini'] ?? 0, 0, ',', '.') }}</div>
                        <div class="stats-label">Pendapatan Bulan Ini</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-arrow-up me-1"></i>
                                <span class="fw-semibold">+30%</span> dari bulan lalu
                            </small>
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-money-bill-wave"></i>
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
                        <div class="stats-number">{{ $stats['total_paket'] ?? 0 }}</div>
                        <div class="stats-label">Total Paket</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-arrow-up me-1"></i>
                                <span class="fw-semibold">+3</span> paket baru
                            </small>
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Row -->
<div class="row g-4">
    <!-- Pendapatan per Outlet -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>Pendapatan per Outlet (Bulan Ini)
                </h5>
            </div>
            <div class="card-body">
                @forelse($pendapatan_per_outlet ?? [] as $outlet)
                <div class="d-flex justify-content-between align-items-center p-3 mb-3 rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-store text-primary"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $outlet->nama }}</div>
                            <small class="text-muted">Outlet</small>
                        </div>
                    </div>
                    <div>
                        <span class="badge bg-primary fs-6 px-3 py-2">Rp {{ number_format($outlet->total, 0, ',', '.') }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <div class="text-muted">
                        <i class="fas fa-chart-pie fs-1 mb-3 d-block"></i>
                        <h6>Belum ada data pendapatan</h6>
                        <p class="mb-0">Data pendapatan akan muncul setelah ada transaksi</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Recent Transactions -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="fas fa-clock me-2 text-primary"></i>Transaksi Terbaru
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Invoice</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Member</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Outlet</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Status</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Total</th>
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
                                <td class="py-3 px-4">{{ $transaction->outlet->nama ?? 'N/A' }}</td>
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
                                    <span class="fw-bold text-success">
                                        Rp {{ number_format($transaction->total ?? 0, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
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
</div>

<!-- Bottom Row -->
<div class="row g-4 mt-4">
    <!-- System Info -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="fas fa-info-circle me-2 text-info"></i>Informasi Sistem
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                            <div class="bg-info bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-code-branch text-info"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Versi</div>
                                <div class="text-muted">1.0.0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-clock text-success"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Terakhir Update</div>
                                <div class="text-muted">{{ now()->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Status</div>
                                <div class="text-success fw-semibold">Aktif</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-crown text-warning"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Role</div>
                                <div class="text-muted">Owner</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Performance Summary -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="fas fa-trophy me-2 text-warning"></i>Ringkasan Performa
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="mb-4">
                        <div class="bg-success bg-opacity-10 rounded-circle p-4 d-inline-block mb-3">
                            <i class="fas fa-shopping-cart text-success fs-1"></i>
                        </div>
                        <h3 class="text-success fw-bold">{{ $stats['total_transaksi_bulan_ini'] ?? 0 }}</h3>
                        <p class="mb-0 text-muted">Transaksi Bulan Ini</p>
                    </div>
                    <hr>
                    <div class="mt-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-4 d-inline-block mb-3">
                            <i class="fas fa-money-bill-wave text-primary fs-1"></i>
                        </div>
                        <h4 class="text-primary fw-bold">Rp {{ number_format($stats['total_pendapatan_bulan_ini'] ?? 0, 0, ',', '.') }}</h4>
                        <p class="mb-0 text-muted">Total Pendapatan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="fas fa-bolt me-2 text-warning"></i>Cetak Laporan
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('reports.export') }}" class="btn btn-success">
                        <i class="fas fa-download me-2"></i>Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection