@extends('layouts.app')

@section('title', 'Detail Member - Laundry Management')

@section('page-title', 'Detail Member')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Detail Member - {{ $member->nama }}</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Nama Lengkap:</strong></td>
                                <td>{{ $member->nama }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jenis Kelamin:</strong></td>
                                <td>
                                    <span class="badge {{ $member->jenis_kelamin == 'L' ? 'bg-primary' : 'bg-pink' }}">
                                        {{ $member->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Telepon:</strong></td>
                                <td>{{ $member->tlp }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Tanggal Daftar:</strong></td>
                                <td>{{ $member->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Terakhir Update:</strong></td>
                                <td>{{ $member->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <h6>Alamat</h6>
                <div class="alert alert-light">
                    {{ $member->alamat }}
                </div>

                <div class="mt-4">
                    <a href="{{ route('members.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <a href="{{ route('members.edit', $member) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Member
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Riwayat Transaksi</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Fitur riwayat transaksi akan ditambahkan di versi selanjutnya.</p>
                <a href="{{ route('transaksi.create') }}?member_id={{ $member->id }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus me-2"></i>Transaksi Baru
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
