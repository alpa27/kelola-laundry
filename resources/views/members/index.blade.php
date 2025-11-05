@extends('layouts.app')

@section('title', 'Kelola Member - Laundry Management')

@section('page-title', 'Kelola Member')

@section('content')
<!-- Header Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); color: white;">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2" style="font-family: 'Poppins', sans-serif; font-weight: 700;">
                            <i class="fas fa-user-friends me-3"></i>Kelola Member
                        </h2>
                        <p class="mb-0 opacity-90">Kelola data member laundry dengan mudah dan efisien</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="d-flex justify-content-end">
                            <div class="text-center">
                                <div class="fs-1 mb-2">
                                    <i class="fas fa-users"></i>
                                </div>
                                <small class="opacity-75">Total: {{ $members->total() }} Member</small>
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
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold" style="font-family: 'Poppins', sans-serif;">
                        <i class="fas fa-list me-2 text-primary"></i>Daftar Member
                    </h5>
                    @if(in_array(Auth::user()->role, ['admin', 'kasir']))
                    <a href="{{ route('members.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Member
                    </a>
                    @endif
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">No</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Nama</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Alamat</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Jenis Kelamin</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Telepon</th>
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Tanggal Daftar</th>
                                @if(in_array(Auth::user()->role, ['admin', 'kasir']))
                                <th class="border-0 py-3 px-4 fw-semibold text-muted">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($members as $member)
                            <tr class="border-bottom">
                                <td class="py-3 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                            <span class="text-primary fw-bold">{{ $loop->iteration + ($members->currentPage() - 1) * $members->perPage() }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-user text-success"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $member->nama }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-map-marker-alt text-info"></i>
                                        </div>
                                        <div class="text-truncate" style="max-width: 200px;" title="{{ $member->alamat }}">
                                            {{ $member->alamat }}
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="badge rounded-pill px-3 py-2 fw-semibold
                                        {{ $member->jenis_kelamin == 'L' ? 'bg-primary' : 'bg-pink' }}">
                                        <i class="fas fa-{{ $member->jenis_kelamin == 'L' ? 'male' : 'female' }} me-1"></i>
                                        {{ $member->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-phone text-warning"></i>
                                        </div>
                                        <div>{{ $member->tlp }}</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-muted">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-secondary bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-calendar text-secondary"></i>
                                        </div>
                                        <div>{{ $member->created_at->format('d/m/Y') }}</div>
                                    </div>
                                </td>
                                @if(in_array(Auth::user()->role, ['admin', 'kasir']))
                                <td class="py-3 px-4">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('members.show', $member) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus member ini?')" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ in_array(Auth::user()->role, ['admin', 'kasir']) ? '7' : '6' }}" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-user-friends fs-1 mb-3 d-block"></i>
                                        <h6>Belum ada member</h6>
                                        <p class="mb-0">Member akan muncul di sini setelah ada data</p>
                                        @if(in_array(Auth::user()->role, ['admin', 'kasir']))
                                        <a href="{{ route('members.create') }}" class="btn btn-primary mt-3">
                                            <i class="fas fa-plus me-2"></i>Tambah Member Pertama
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($members->hasPages())
                <div class="d-flex justify-content-center py-4">
                    <nav aria-label="Page navigation">
                        {{ $members->links() }}
                    </nav>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
