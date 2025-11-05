@extends('layouts.app')

@section('title', 'Edit Transaksi - Laundry Management')
@section('page-title', 'Edit Transaksi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Transaksi - {{ $transaksi->kode_invoice }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('transaksi.update', $transaksi) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Invoice</label>
                                <input type="text" class="form-control" value="{{ $transaksi->kode_invoice }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Member</label>
                                <input type="text" class="form-control" value="{{ $transaksi->member->nama ?? 'N/A' }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="baru" {{ old('status', $transaksi->status) == 'baru' ? 'selected' : '' }}>Baru</option>
                                    <option value="proses" {{ old('status', $transaksi->status) == 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ old('status', $transaksi->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="diambil" {{ old('status', $transaksi->status) == 'diambil' ? 'selected' : '' }}>Diambil</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="dibayar" class="form-label">Pembayaran <span class="text-danger">*</span></label>
                                <select class="form-select @error('dibayar') is-invalid @enderror" 
                                        id="dibayar" name="dibayar" required>
                                    <option value="belum_dibayar" {{ old('dibayar', $transaksi->dibayar) == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                                    <option value="dibayar" {{ old('dibayar', $transaksi->dibayar) == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                                </select>
                                @error('dibayar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                                                    <th>Paket</th>
                                                    <th>Qty</th>
                                                    <th>Harga Satuan</th>
                                                    <th>Subtotal</th>
                                                    <th>Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($transaksi->detailTransaksi as $detail)
                                                <tr>
                                                    <td>{{ $detail->paket->nama_paket ?? 'N/A' }}</td>
                                                    <td>{{ $detail->qty }}</td>
                                                    <td>Rp {{ number_format($detail->paket->harga ?? 0, 0, ',', '.') }}</td>
                                                    <td>Rp {{ number_format(($detail->qty * $detail->paket->harga), 0, ',', '.') }}</td>
                                                    <td>{{ $detail->keterangan ?? '-' }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-calculator me-2"></i>Ringkasan Transaksi</h6>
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
                                                <strong>Total</strong><br>
                                                <span class="h4 text-primary">Rp {{ number_format($transaksi->total ?? 0, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('transaksi.show', $transaksi) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
