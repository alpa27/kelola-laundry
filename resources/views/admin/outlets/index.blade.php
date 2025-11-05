@extends('layouts.app')

@section('title', 'Kelola Outlet - Laundry Management')

@section('page-title', 'Kelola Outlet')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-store me-2"></i>Daftar Outlet</h5>
                    <a href="{{ route('admin.outlets.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Outlet
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Outlet</th>
                                <th>Alamat</th>
                                <th>Telepon</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($outlets as $outlet)
                            <tr>
                                <td>{{ $loop->iteration + ($outlets->currentPage() - 1) * $outlets->perPage() }}</td>
                                <td><strong>{{ $outlet->nama }}</strong></td>
                                <td>{{ $outlet->alamat }}</td>
                                <td>{{ $outlet->tlp }}</td>
                                <td>{{ $outlet->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.outlets.show', $outlet) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.outlets.edit', $outlet) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.outlets.destroy', $outlet) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus outlet ini?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada outlet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center">
                    {{ $outlets->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
