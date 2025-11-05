@extends('layouts.app')

@section('title', 'Transaksi Baru - Laundry Management')

@section('page-title', 'Form Transaksi Baru')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Form Transaksi Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('transaksi.store') }}" method="POST" id="transaksiForm">
                    @csrf
                    
                    <!-- Member, Status, dan Pembayaran -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Transaksi</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="id_member" class="form-label">Member <span class="text-danger">*</span></label>
                                        <select class="form-select @error('id_member') is-invalid @enderror" 
                                                id="id_member" name="id_member" required>
                                            <option value="">Pilih Member</option>
                                            @foreach($members as $member)
                                                <option value="{{ $member->id }}" {{ old('id_member') == $member->id ? 'selected' : '' }}>
                                                    {{ $member->nama }} - {{ $member->tlp }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('id_member')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="form-select @error('status') is-invalid @enderror" 
                                                id="status" name="status" required>
                                            <option value="baru" {{ old('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                                            <option value="proses" {{ old('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                                            <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="diambil" {{ old('status') == 'diambil' ? 'selected' : '' }}>Diambil</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="dibayar" class="form-label">Pembayaran <span class="text-danger">*</span></label>
                                        <select class="form-select @error('dibayar') is-invalid @enderror" 
                                                id="dibayar" name="dibayar" required>
                                            <option value="belum_dibayar" {{ old('dibayar') == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                                            <option value="dibayar" {{ old('dibayar') == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                                        </select>
                                        @error('dibayar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paket Laundry -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-box me-2"></i>Paket Laundry</h6>
                        </div>
                        <div class="card-body">
                                <div id="paketContainer">
                                    <div class="row paket-row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Paket</label>
                                            <select class="form-select paket-select" name="pakets[0][id_paket]" required>
                                                <option value="">Pilih Paket</option>
                                                @foreach($pakets as $paket)
                                                    <option value="{{ $paket->id }}" data-harga="{{ $paket->harga }}">
                                                        {{ $paket->nama_paket }} - Rp {{ number_format($paket->harga, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Qty</label>
                                            <input type="number" class="form-control qty-input" name="pakets[0][qty]" min="1" value="1" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Keterangan</label>
                                            <input type="text" class="form-control" name="pakets[0][keterangan]" placeholder="Opsional">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Subtotal</label>
                                            <input type="text" class="form-control subtotal" readonly>
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label">&nbsp;</label>
                                            <button type="button" class="btn btn-danger btn-sm w-100 remove-paket" style="display: none;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-success btn-sm mb-3" id="addPaket">
                                    <i class="fas fa-plus me-2"></i>Tambah Paket
                                </button>
                        </div>
                    </div>

                    <!-- Perhitungan -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-calculator me-2"></i>Perhitungan</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="biaya_tambahan" class="form-label">Biaya Tambahan</label>
                                        <input type="number" class="form-control" id="biaya_tambahan" name="biaya_tambahan" 
                                               value="{{ old('biaya_tambahan', 0) }}" min="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="diskon" class="form-label">Diskon</label>
                                        <input type="number" class="form-control" id="diskon" name="diskon" 
                                               value="{{ old('diskon', 0) }}" min="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="pajak" class="form-label">Pajak</label>
                                        <input type="number" class="form-control" id="pajak" name="pajak" 
                                               value="{{ old('pajak', 0) }}" min="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Total</label>
                                        <input type="text" class="form-control bg-light" id="total" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Panel Informasi -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h6><i class="fas fa-lightbulb me-2"></i>Tips:</h6>
                    <ul class="mb-0">
                        <li>Pilih member yang sudah terdaftar</li>
                        <li>Status "Baru" untuk transaksi baru</li>
                        <li>Tambahkan paket laundry sesuai kebutuhan</li>
                        <li>Periksa total sebelum menyimpan</li>
                        <li>Transaksi akan tersimpan setelah klik "Simpan Transaksi"</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let paketIndex = 1;

$(document).ready(function() {
    // Add new paket row
    $('#addPaket').click(function() {
        const newRow = `
            <div class="row paket-row mb-3">
                <div class="col-md-4">
                    <select class="form-select paket-select" name="pakets[${paketIndex}][id_paket]" required>
                        <option value="">Pilih Paket</option>
                        @foreach($pakets as $paket)
                            <option value="{{ $paket->id }}" data-harga="{{ $paket->harga }}">
                                {{ $paket->nama_paket }} - Rp {{ number_format($paket->harga, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control qty-input" name="pakets[${paketIndex}][qty]" min="1" value="1" required>
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control" name="pakets[${paketIndex}][keterangan]" placeholder="Opsional">
                </div>
                <div class="col-md-2">
                    <input type="text" class="form-control subtotal" readonly>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm w-100 remove-paket">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        $('#paketContainer').append(newRow);
        paketIndex++;
        updateRemoveButtons();
    });

    // Remove paket row
    $(document).on('click', '.remove-paket', function() {
        $(this).closest('.paket-row').remove();
        updateRemoveButtons();
        calculateTotal();
    });

    // Calculate subtotal when paket or qty changes
    $(document).on('change', '.paket-select, .qty-input', function() {
        const row = $(this).closest('.paket-row');
        const selectedOption = row.find('.paket-select option:selected');
        const harga = parseFloat(selectedOption.data('harga')) || 0;
        const qty = parseFloat(row.find('.qty-input').val()) || 0;
        const subtotal = harga * qty;
        
        row.find('.subtotal').val(subtotal.toLocaleString('id-ID'));
        calculateTotal();
    });

    // Calculate total when additional costs change
    $(document).on('input', '#biaya_tambahan, #diskon, #pajak', calculateTotal);

    // Initial calculation
    calculateTotal();
});

function updateRemoveButtons() {
    const rows = $('.paket-row');
    rows.find('.remove-paket').hide();
    if (rows.length > 1) {
        rows.find('.remove-paket').show();
    }
}

function calculateTotal() {
    let subtotal = 0;
    $('.subtotal').each(function() {
        const value = $(this).val().replace(/\./g, '');
        subtotal += parseFloat(value) || 0;
    });
    
    const biaya_tambahan = parseFloat($('#biaya_tambahan').val()) || 0;
    const diskon = parseFloat($('#diskon').val()) || 0;
    const pajak = parseFloat($('#pajak').val()) || 0;
    
    const total = subtotal + biaya_tambahan - diskon + pajak;
    $('#total').val('Rp ' + total.toLocaleString('id-ID'));
}
</script>
@endsection
