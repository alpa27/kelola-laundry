@extends('layouts.app')

@section('title', 'Kelola Paket - Laundry Management')

@section('page-title', 'Kelola Paket')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-box me-2"></i>Daftar Paket</h5>
                    <a href="{{ route('admin.pakets.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Paket
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Paket</th>
                                <th>Jenis</th>
                                <th>Outlet</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pakets as $paket)
                            <tr>
                                <td>{{ $loop->iteration + ($pakets->currentPage() - 1) * $pakets->perPage() }}</td>
                                <td><strong>{{ $paket->nama_paket }}</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($paket->jenis) }}</span>
                                </td>
                                <td>{{ $paket->outlet->nama ?? 'N/A' }}</td>
                                <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.pakets.edit', $paket) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.pakets.destroy', $paket) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus paket ini?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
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
                
                <div class="d-flex justify-content-center">
                    {{ $pakets->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
