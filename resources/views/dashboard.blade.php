@extends('layouts.app')

@section('title', 'Dashboard - SAP MM Learning Portal')

@section('content')
<div class="section-title">
    <span class="bar"></span>
    <h1 class="mb-0 h3">Dashboard</h1>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <i class="bi bi-terminal fs-4 text-info mb-2 d-block"></i>
                <div class="stat-value">{{ $stats['total_tcode'] }}</div>
                <div class="stat-label">Total TCode</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <i class="bi bi-table fs-4 text-info mb-2 d-block"></i>
                <div class="stat-value">{{ $stats['total_table'] }}</div>
                <div class="stat-label">Total Tabel</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <i class="bi bi-folder2-open fs-4 text-info mb-2 d-block"></i>
                <div class="stat-value">{{ $stats['total_project'] }}</div>
                <div class="stat-label">Total Project</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <i class="bi bi-diagram-3 fs-4 text-info mb-2 d-block"></i>
                <div class="stat-value">{{ $stats['total_bsp'] }}</div>
                <div class="stat-label">Total BSP Analysis</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0"><i class="bi bi-graph-up-arrow text-info"></i> Progress Pembelajaran</h5>
            <span class="badge bg-primary">{{ $stats['total_learning'] }} materi tersedia</span>
        </div>
        <div class="progress" style="height: 1.5rem;">
            <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
        </div>
        <small class="text-muted d-block mt-2">Progress tracking per user akan tersedia pada iterasi berikutnya.</small>
    </div>
</div>
@endsection
