@extends('layouts.app')

@section('title', 'Daftar Outlet - Laundry Management')

@section('page-title', 'Daftar Outlet')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-store me-2"></i>Daftar Outlet Laundry</h5>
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
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($outlets as $outlet)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $outlet->nama }}</strong></td>
                                <td>{{ $outlet->alamat }}</td>
                                <td>{{ $outlet->tlp }}</td>
                                <td>
                                    <a href="{{ route('outlets.show', $outlet->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada outlet</td>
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
