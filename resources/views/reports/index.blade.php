@extends('layouts.app')

@section('title', 'Laporan Transaksi - Laundry Management')

@section('page-title', 'Laporan Transaksi')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">
                        <i class="fas fa-chart-bar me-2 text-primary"></i>Laporan Transaksi
                    </h2>
                    <p class="text-muted mb-0">Analisis dan monitoring transaksi laundry</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('reports.export-pdf', request()->query()) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-filter me-2"></i>Filter Laporan
                    </h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('reports.index') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="outlet_id" class="form-label">Outlet</label>
                                <select class="form-select" id="outlet_id" name="outlet_id">
                                    <option value="">Semua Outlet</option>
                                    @foreach($outlets as $outlet)
                                        <option value="{{ $outlet->id }}" {{ $outlet_id == $outlet->id ? 'selected' : '' }}>
                                            {{ $outlet->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" 
                                       value="{{ $start_date }}">
                            </div>
                            <div class="col-md-3">
                                <label for="end_date" class="form-label">Tanggal Akhir</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" 
                                       value="{{ $end_date }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-2"></i>Filter Data
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-shopping-cart text-primary fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ $stats['total_transaksi'] }}</h4>
                            <p class="text-muted mb-0">Total Transaksi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-money-bill-wave text-success fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</h4>
                            <p class="text-muted mb-0">Total Pendapatan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-clock text-warning fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ $stats['transaksi_belum_dibayar'] }}</h4>
                            <p class="text-muted mb-0">Belum Dibayar</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-check-circle text-info fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ $stats['transaksi_selesai'] }}</h4>
                            <p class="text-muted mb-0">Transaksi Selesai</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2 text-primary"></i>Data Transaksi
                        </h5>
                        <span class="badge bg-primary">{{ $transactions->total() }} Total Data</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="reportsTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 py-3 px-4">No</th>
                                    <th class="border-0 py-3 px-4">Invoice</th>
                                    <th class="border-0 py-3 px-4">Member</th>
                                    <th class="border-0 py-3 px-4">Outlet</th>
                                    <th class="border-0 py-3 px-4">Tanggal</th>
                                    <th class="border-0 py-3 px-4">Status</th>
                                    <th class="border-0 py-3 px-4">Dibayar</th>
                                    <th class="border-0 py-3 px-4">Total</th>
                                    <th class="border-0 py-3 px-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr class="border-bottom">
                                    <td class="py-3 px-4">
                                        <span class="badge bg-light text-dark">{{ $loop->iteration + ($transactions->currentPage() - 1) * $transactions->perPage() }}</span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <strong class="text-primary">{{ $transaction->kode_invoice }}</strong>
                                    </td>
                                    <td class="py-3 px-4">{{ $transaction->member->nama ?? 'N/A' }}</td>
                                    <td class="py-3 px-4">{{ $transaction->outlet->nama ?? 'N/A' }}</td>
                                    <td class="py-3 px-4 text-muted">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="py-3 px-4">
                                        <span class="badge rounded-pill
                                            @if($transaction->status == 'selesai') bg-success
                                            @elseif($transaction->status == 'diambil') bg-info
                                            @elseif($transaction->status == 'proses') bg-warning
                                            @else bg-secondary
                                            @endif">
                                            {{ ucfirst($transaction->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="badge rounded-pill
                                            @if($transaction->dibayar == 'dibayar') bg-success
                                            @else bg-danger
                                            @endif">
                                            {{ ucfirst(str_replace('_', ' ', $transaction->dibayar)) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <strong class="text-success">Rp {{ number_format($transaction->total ?? 0, 0, ',', '.') }}</strong>
                                    </td>
                                    <td class="py-3 px-4">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" 
                                                data-bs-target="#detailModal{{ $transaction->id }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                            <h5>Tidak ada data transaksi</h5>
                                            <p class="mb-0">Data transaksi akan muncul di sini setelah ada transaksi</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($transactions->hasPages())
                    <div class="d-flex justify-content-center py-4 border-top">
                        {{ $transactions->appends(request()->query())->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

<!-- Render modals outside table to avoid DataTables column mismatch -->
@if(isset($transactions) && $transactions->count() > 0)
@foreach($transactions as $transaction)
<div class="modal fade" id="detailModal{{ $transaction->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Transaksi - {{ $transaction->kode_invoice }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informasi Transaksi</h6>
                        <p><strong>Invoice:</strong> {{ $transaction->kode_invoice }}</p>
                        <p><strong>Member:</strong> {{ $transaction->member->nama ?? 'N/A' }}</p>
                        <p><strong>Outlet:</strong> {{ $transaction->outlet->nama ?? 'N/A' }}</p>
                        <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Status & Pembayaran</h6>
                        <p><strong>Status:</strong>
                            <span class="badge bg-primary">{{ ucfirst($transaction->status) }}</span>
                        </p>
                        <p><strong>Dibayar:</strong>
                            <span class="badge {{ $transaction->dibayar == 'dibayar' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst(str_replace('_', ' ', $transaction->dibayar)) }}
                            </span>
                        </p>
                        <p><strong>Total:</strong> Rp {{ number_format($transaction->total ?? 0, 0, ',', '.') }}</p>
                    </div>
                </div>
                <hr>
                <h6>Detail Paket</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Paket</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaction->detailTransaksi as $detail)
                            <tr>
                                <td>{{ $detail->paket->nama_paket ?? 'N/A' }}</td>
                                <td>{{ $detail->qty }}</td>
                                <td>Rp {{ number_format($detail->paket->harga ?? 0, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format(($detail->qty * $detail->paket->harga), 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada detail paket</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
@endif
    </div>
</div>
@endsection

