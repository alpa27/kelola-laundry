@extends('layouts.app')

@section('title', 'Daftar Transaksi - Laundry Management')

@section('content')
<!-- Header Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-0">
                            <i class="fas fa-shopping-cart me-2"></i>Daftar Transaksi
                        </h4>
                        <small class="opacity-75">Kelola semua transaksi laundry dengan mudah</small>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="d-flex justify-content-end align-items-center">
                            <div class="text-center">
                                <div class="fs-2 mb-1">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <small class="opacity-75">Total: {{ $transaksis->total() }} Transaksi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Daftar Transaksi
                    </h5>
                    @if(in_array(Auth::user()->role, ['admin', 'kasir']))
                    <a href="{{ route('transaksi.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Transaksi Baru
                    </a>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Invoice</th>
                                <th>Member</th>
                                <th>Outlet</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Dibayar</th>
                                <th>Total</th>
                                @if(in_array(Auth::user()->role, ['admin', 'kasir']))
                                <th>Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksis as $transaksi)
                            <tr>
                                <td>{{ $loop->iteration + ($transaksis->currentPage() - 1) * $transaksis->perPage() }}</td>
                                <td>
                                    <strong>{{ $transaksi->kode_invoice }}</strong>
                                </td>
                                <td>{{ $transaksi->member->nama ?? 'N/A' }}</td>
                                <td>{{ $transaksi->outlet->nama ?? 'N/A' }}</td>
                                <td>{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge 
                                        @if($transaksi->status == 'selesai') bg-success
                                        @elseif($transaksi->status == 'diambil') bg-info
                                        @elseif($transaksi->status == 'proses') bg-warning
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst($transaksi->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($transaksi->dibayar == 'dibayar') bg-success
                                        @else bg-danger
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', $transaksi->dibayar)) }}
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-success">
                                        Rp {{ number_format($transaksi->total ?? 0, 0, ',', '.') }}
                                    </strong>
                                </td>
                                @if(in_array(Auth::user()->role, ['admin', 'kasir']))
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('transaksi.show', $transaksi) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('transaksi.struk', $transaksi) }}" class="btn btn-sm btn-success" title="Cetak Struk" target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <a href="{{ route('transaksi.edit', $transaksi) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" title="Hapus" 
                                                data-bs-toggle="modal" data-bs-target="#deleteModal{{ $transaksi->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ in_array(Auth::user()->role, ['admin', 'kasir']) ? '9' : '8' }}" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-shopping-cart fa-3x mb-3 d-block"></i>
                                        <h5>Belum ada transaksi</h5>
                                        <p class="mb-0">Transaksi akan muncul di sini setelah ada data</p>
                                        @if(in_array(Auth::user()->role, ['admin', 'kasir']))
                                        <a href="{{ route('transaksi.create') }}" class="btn btn-success mt-3">
                                            <i class="fas fa-plus me-2"></i>Buat Transaksi Pertama
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($transaksis->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $transaksis->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
@foreach($transaksis as $transaksi)
<div class="modal fade" id="deleteModal{{ $transaksi->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $transaksi->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel{{ $transaksi->id }}">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-warning me-2"></i>
                    <strong>Peringatan!</strong> Tindakan ini tidak dapat dibatalkan.
                </div>
                <p>Apakah Anda yakin ingin menghapus transaksi berikut?</p>
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">{{ $transaksi->kode_invoice }}</h6>
                        <p class="card-text mb-1">
                            <strong>Member:</strong> {{ $transaksi->member->nama ?? 'N/A' }}<br>
                            <strong>Outlet:</strong> {{ $transaksi->outlet->nama ?? 'N/A' }}<br>
                            <strong>Status:</strong> 
                            <span class="badge bg-{{ $transaksi->status == 'selesai' ? 'success' : ($transaksi->status == 'proses' ? 'warning' : ($transaksi->status == 'diambil' ? 'info' : 'secondary')) }}">
                                {{ ucfirst($transaksi->status) }}
                            </span><br>
                            <strong>Total:</strong> Rp {{ number_format($transaksi->total ?? 0, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <form action="{{ route('transaksi.destroy', $transaksi) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection
