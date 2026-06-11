@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1"><i class="bi bi-gear"></i> Admin Panel</h3>
        <p class="text-muted mb-0 small">Kelola data TCode, Tabel, dan Materi Pembelajaran</p>
    </div>
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body text-center">
                <div class="icon-badge"><i class="bi bi-terminal"></i></div>
                <h4 class="mb-0">{{ $totalTcodes }}</h4>
                <small class="text-muted">Total TCode</small>
                <a href="{{ route('admin.tcodes.index') }}" class="btn btn-sm btn-outline-primary mt-2 w-100">Kelola TCode</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body text-center">
                <div class="icon-badge"><i class="bi bi-table"></i></div>
                <h4 class="mb-0">{{ $totalTables }}</h4>
                <small class="text-muted">Total Tabel</small>
                <a href="{{ route('admin.tables.index') }}" class="btn btn-sm btn-outline-primary mt-2 w-100">Kelola Tabel</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body text-center">
                <div class="icon-badge"><i class="bi bi-journal-text"></i></div>
                <h4 class="mb-0">{{ $totalTopics }}</h4>
                <small class="text-muted">Total Topik Learning</small>
                <a href="{{ route('admin.learning.index') }}" class="btn btn-sm btn-outline-primary mt-2 w-100">Kelola Learning</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="small fw-semibold">TCode Terbaru</span>
                <a href="{{ route('admin.tcodes.index') }}" class="small">Lihat semua</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse ($recentTcodes as $t)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div><code class="text-info">{{ $t->code }}</code> <small class="text-muted">{{ $t->name }}</small></div>
                            <small class="badge bg-secondary">{{ $t->module }}</small>
                        </li>
                    @empty
                        <li class="list-group-item text-muted small">Belum ada data.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="small fw-semibold">Tabel Terbaru</span>
                <a href="{{ route('admin.tables.index') }}" class="small">Lihat semua</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse ($recentTables as $t)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div><code class="text-info">{{ $t->table_name }}</code> <small class="text-muted">{{ Str::limit($t->description, 40) }}</small></div>
                        </li>
                    @empty
                        <li class="list-group-item text-muted small">Belum ada data.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
