@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-history me-2"></i>Riwayat Aktivitas
                        </h3>
                        <div class="card-tools">
                            <span class="badge bg-primary">{{ $activities->total() }} Total Aktivitas</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($activities->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="activityLogsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Aktivitas</th>
                                        <th>Deskripsi</th>
                                        <th>Waktu</th>
                                        <th>IP Address</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activities as $index => $activity)
                                        <tr>
                                            <td>{{ $activities->firstItem() + $index }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-{{ $activity->activity_color }} text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $activity->user->name ?? 'Unknown' }}</div>
                                                        <small class="text-muted">{{ $activity->user->email ?? '' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $activity->activity_color }}">
                                                    <i class="{{ $activity->activity_icon }} me-1"></i>
                                                    {{ ucfirst($activity->activity_type) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 200px;" title="{{ $activity->description }}">
                                                    {{ $activity->description }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-nowrap">
                                                    {{ $activity->created_at->format('d/m/Y') }}
                                                    <br>
                                                    <small class="text-muted">{{ $activity->created_at->format('H:i:s') }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <code>{{ $activity->ip_address }}</code>
                                            </td>
                                            <td>
                                                <a href="{{ route('activity-logs.show', $activity) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-history fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada aktivitas</h5>
                            <p class="text-muted">Aktivitas akan muncul di sini setelah ada kegiatan di sistem.</p>
                        </div>
                    @endif
                </div>
                
                @if($activities->hasPages())
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Menampilkan {{ $activities->firstItem() ?? 0 }} sampai {{ $activities->lastItem() ?? 0 }} dari {{ $activities->total() }} aktivitas
                        </div>
                        <div>
                            {{ $activities->links() }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 14px;
}

.table th {
    background-color: #f8f9fa;
    border-top: none;
    font-weight: 600;
}

.table td {
    vertical-align: middle;
}

.badge {
    font-size: 0.75em;
}

.text-truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Pagination styling */
.pagination {
    margin-bottom: 0;
}

.card-footer {
    border-top: 1px solid #dee2e6;
    background-color: #f8f9fa !important;
}

/* Hide DataTables pagination if exists */
.dataTables_paginate,
.dataTables_info,
.dataTables_length,
.dataTables_filter,
.dataTables_wrapper .dataTables_paginate,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
    display: none !important;
}

/* Remove DataTables wrapper styling */
.dataTables_wrapper {
    padding: 0 !important;
}

.dataTables_wrapper .dataTables_paginate {
    margin-top: 0 !important;
}

/* Ensure our custom pagination is visible */
.card-footer .pagination {
    display: block !important;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Prevent DataTables initialization on activity logs table
    if ($.fn.DataTable.isDataTable('#activityLogsTable')) {
        $('#activityLogsTable').DataTable().destroy();
    }
    
    // Remove any DataTables elements that might have been created
    $('#activityLogsTable').closest('.dataTables_wrapper').removeClass('dataTables_wrapper');
    $('#activityLogsTable').unwrap();
});
</script>
@endpush
