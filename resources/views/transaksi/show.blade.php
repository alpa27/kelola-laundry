@extends('layouts.app')

@section('title', 'Detail Transaksi - Laundry Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-eye me-2"></i>Detail Transaksi - {{ $transaksi->kode_invoice }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Transaksi</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <td width="40%"><strong>Invoice:</strong></td>
                                        <td>{{ $transaksi->kode_invoice }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Member:</strong></td>
                                        <td>{{ $transaksi->member->nama ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Outlet:</strong></td>
                                        <td>{{ $transaksi->outlet->nama ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal:</strong></td>
                                        <td>{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Batas Waktu:</strong></td>
                                        <td>{{ $transaksi->batas_waktu ? \Carbon\Carbon::parse($transaksi->batas_waktu)->format('d/m/Y') : 'N/A' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-credit-card me-2"></i>Status & Pembayaran</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <td width="40%"><strong>Status:</strong></td>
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
                                    </tr>
                                    <tr>
                                        <td><strong>Dibayar:</strong></td>
                                        <td>
                                            <span class="badge 
                                                @if($transaksi->dibayar == 'dibayar') bg-success
                                                @else bg-danger
                                                @endif">
                                                {{ ucfirst(str_replace('_', ' ', $transaksi->dibayar)) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal Bayar:</strong></td>
                                        <td>{{ $transaksi->tgl_bayar ? \Carbon\Carbon::parse($transaksi->tgl_bayar)->format('d/m/Y H:i') : 'Belum dibayar' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total:</strong></td>
                                        <td class="h5 text-primary">Rp {{ number_format($transaksi->total ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-box me-2"></i>Detail Paket</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Paket</th>
                                                <th>Qty</th>
                                                <th>Harga Satuan</th>
                                                <th>Subtotal</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($transaksi->detailTransaksi as $index => $detail)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $detail->paket->nama_paket ?? 'N/A' }}</td>
                                                <td>{{ $detail->qty }}</td>
                                                <td>Rp {{ number_format($detail->paket->harga ?? 0, 0, ',', '.') }}</td>
                                                <td>Rp {{ number_format(($detail->qty * $detail->paket->harga), 0, ',', '.') }}</td>
                                                <td>{{ $detail->keterangan ?? '-' }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center">Tidak ada detail paket</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($transaksi->biaya_tambahan > 0 || $transaksi->diskon > 0 || $transaksi->pajak > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-calculator me-2"></i>Perhitungan Tambahan</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <strong>Biaya Tambahan</strong><br>
                                            <span class="h6 text-info">Rp {{ number_format($transaksi->biaya_tambahan ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <strong>Diskon</strong><br>
                                            <span class="h6 text-warning">Rp {{ number_format($transaksi->diskon ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <strong>Pajak</strong><br>
                                            <span class="h6 text-secondary">Rp {{ number_format($transaksi->pajak ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <strong>Total Akhir</strong><br>
                                            <span class="h4 text-primary">Rp {{ number_format($transaksi->total ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <div>
                                <a href="{{ route('transaksi.struk', $transaksi) }}" class="btn btn-success me-2" target="_blank">
                                    <i class="fas fa-print me-2"></i>Cetak Struk
                                </a>
                                <a href="{{ route('transaksi.edit', $transaksi) }}" class="btn btn-warning me-2">
                                    <i class="fas fa-edit me-2"></i>Edit Transaksi
                                </a>
                                @if(in_array(Auth::user()->role, ['admin', 'kasir']))
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                    <i class="fas fa-trash me-2"></i>Hapus Transaksi
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
@if(in_array(Auth::user()->role, ['admin', 'kasir']))
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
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
@endif
@endsection
