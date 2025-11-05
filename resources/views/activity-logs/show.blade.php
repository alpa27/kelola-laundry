@extends('layouts.app')

@section('title', 'Detail Aktivitas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle me-2"></i>Detail Aktivitas
                        </h3>
                        <a href="{{ route('activity-logs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Informasi Utama -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-info me-2"></i>Informasi Aktivitas
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>Jenis Aktivitas:</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            <span class="badge bg-{{ $activityLog->activity_color }} fs-6">
                                                <i class="{{ $activityLog->activity_icon }} me-1"></i>
                                                {{ ucfirst($activityLog->activity_type) }}
                                            </span>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>Nama Aktivitas:</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            {{ $activityLog->activity_name }}
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>Deskripsi:</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            {{ $activityLog->description }}
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>Waktu:</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            {{ $activityLog->created_at->format('d F Y, H:i:s') }}
                                            <br>
                                            <small class="text-muted">{{ $activityLog->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi User -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-user me-2"></i>Informasi User
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>Nama:</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            {{ $activityLog->user->name ?? 'Unknown' }}
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>Email:</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            {{ $activityLog->user->email ?? 'N/A' }}
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>Role:</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            <span class="badge bg-info">{{ $activityLog->user->role ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi Teknis -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-cog me-2"></i>Informasi Teknis
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>IP Address:</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            <code>{{ $activityLog->ip_address }}</code>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>URL:</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            <code>{{ $activityLog->url ?? 'N/A' }}</code>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>Method:</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            <span class="badge bg-secondary">{{ $activityLog->method ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>User Agent:</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            <small class="text-muted">{{ $activityLog->user_agent ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <!-- Perubahan Data -->
                            @if($activityLog->old_values || $activityLog->new_values)
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-exchange-alt me-2"></i>Perubahan Data
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        @if($activityLog->old_values)
                                            <h6 class="text-danger">
                                                <i class="fas fa-minus-circle me-1"></i>Data Lama:
                                            </h6>
                                            <pre class="bg-light p-2 rounded"><code>{{ json_encode($activityLog->old_values, JSON_PRETTY_PRINT) }}</code></pre>
                                        @endif

                                        @if($activityLog->new_values)
                                            <h6 class="text-success">
                                                <i class="fas fa-plus-circle me-1"></i>Data Baru:
                                            </h6>
                                            <pre class="bg-light p-2 rounded"><code>{{ json_encode($activityLog->new_values, JSON_PRETTY_PRINT) }}</code></pre>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Model Information -->
                            @if($activityLog->model_type && $activityLog->model_id)
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-database me-2"></i>Model Information
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <strong>Model:</strong>
                                            </div>
                                            <div class="col-sm-8">
                                                <code>{{ $activityLog->model_type }}</code>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <strong>ID:</strong>
                                            </div>
                                            <div class="col-sm-8">
                                                <code>{{ $activityLog->model_id }}</code>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}

.badge {
    font-size: 0.875em;
}

pre {
    font-size: 0.875em;
    max-height: 200px;
    overflow-y: auto;
}

code {
    font-size: 0.875em;
}
</style>
@endpush
