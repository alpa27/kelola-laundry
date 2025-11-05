@extends('layouts.app')

@section('title', 'Daftar Paket - Laundry Management')

@section('page-title', 'Daftar Paket')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-box me-2"></i>Daftar Paket Laundry</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Paket</th>
                                <th>Jenis</th>
                                <th>Harga</th>
                                <th>Outlet</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pakets as $paket)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $paket->nama_paket }}</strong></td>
                                <td>
                                    <span class="badge bg-primary">{{ ucfirst($paket->jenis) }}</span>
                                </td>
                                <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                                <td>{{ $paket->outlet->nama ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('pakets.show', $paket->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada paket</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
