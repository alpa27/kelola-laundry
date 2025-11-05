@extends('layouts.app')

@section('title', 'Dashboard Admin - Laundry Management')

@section('page-title', 'Dashboard Admin')

@section('content')
<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2" style="font-family: 'Poppins', sans-serif; font-weight: 700;">
                            <i class="fas fa-crown me-3"></i>Selamat Datang, {{ Auth::user()->name }}!
                        </h2>
                        <p class="mb-0 opacity-90">Kelola seluruh sistem laundry dengan mudah dan efisien</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="d-flex justify-content-end">
                            <div class="text-center">
                                <div class="fs-1 mb-2">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <small class="opacity-75">Admin Dashboard</small>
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
                                <span class="fw-semibold">+12%</span> dari bulan lalu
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
                        <div class="stats-number">{{ $stats['total_users'] ?? 0 }}</div>
                        <div class="stats-label">Total User</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-arrow-up me-1"></i>
                                <span class="fw-semibold">+8%</span> dari bulan lalu
                            </small>
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-users"></i>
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
                        <div class="stats-number">{{ $stats['total_pakets'] ?? 0 }}</div>
                        <div class="stats-label">Total Paket</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-arrow-up me-1"></i>
                                <span class="fw-semibold">+5%</span> dari bulan lalu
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
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number">{{ $stats['total_transaksi'] ?? 0 }}</div>
                        <div class="stats-label">Total Transaksi</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-arrow-up me-1"></i>
                                <span class="fw-semibold">+15%</span> dari bulan lalu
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
</div>

<!-- Transaction Status Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number">{{ $stats['transaksi_belum_dibayar'] ?? 0 }}</div>
                        <div class="stats-label">Belum Dibayar</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Perlu perhatian
                            </small>
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-credit-card"></i>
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
                        <div class="stats-number">{{ $stats['transaksi_selesai'] ?? 0 }}</div>
                        <div class="stats-label">Transaksi Selesai</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-check-circle me-1"></i>
                                Berhasil diselesaikan
                            </small>
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number">{{ $stats['transaksi_proses'] ?? 0 }}</div>
                        <div class="stats-label">Sedang Proses</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-clock me-1"></i>
                                Dalam pengerjaan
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
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number">Rp {{ number_format($stats['total_pendapatan'] ?? 0, 0, ',', '.') }}</div>
                        <div class="stats-label">Total Pendapatan</div>
                        <div class="mt-2">
                            <small class="opacity-75">
                                <i class="fas fa-chart-line me-1"></i>
                                Dari transaksi dibayar
                            </small>
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-dollar-sign"></i>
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
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Outlet</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Status</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Total</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Tanggal</th>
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
                                <td class="py-3 px-4 text-muted">
                                    {{ $transaction->tgl ? \Carbon\Carbon::parse($transaction->tgl)->format('d/m/Y') : 'N/A' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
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

    <!-- System Info & Quick Actions -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="fas fa-bolt me-2 text-warning"></i>Aksi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-primary">
                        <i class="fas fa-shopping-cart me-2"></i>Kelola Transaksi
                    </a>
                    <a href="{{ route('reports.index') }}" class="btn btn-success">
                        <i class="fas fa-chart-bar me-2"></i>Lihat Laporan
                    </a>
                    <a href="{{ route('activity-logs.index') }}" class="btn btn-info">
                        <i class="fas fa-history me-2"></i>Riwayat Aktivitas
                    </a>
                    <a href="{{ route('admin.outlets.index') }}" class="btn btn-secondary">
                        <i class="fas fa-store me-2"></i>Kelola Outlet
                    </a>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="card border-0 shadow-sm mb-4">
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
                </div>
            </div>
        </div>

        <!-- Quick Actions --
    </div>
</div>
@endsection
   