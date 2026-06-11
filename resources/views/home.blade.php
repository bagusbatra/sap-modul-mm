@extends('layouts.app')

@section('title', 'Home - SAP MM Learning Portal')

@section('content')
<div class="hero">
    <span class="badge-pill"><i class="bi bi-stars"></i> SAP Material Management Knowledge Base</span>
    <h1 class="fw-bold mb-3">Belajar &amp; Dokumentasi <span class="gradient-text">SAP MM</span> dalam Satu Tempat</h1>
    <p>
        Pelajari konsep SAP Material Management, jelajahi repository TCode &amp; Tabel SAP,
        ikuti dokumentasi hasil reverse engineering project, dan bangun knowledge base
        internal tim Anda &mdash; semua dalam tampilan modern dan terstruktur.
    </p>
    <div class="d-flex flex-wrap gap-2 mt-3">
        <a href="{{ route('learning.index') }}" class="btn btn-primary"><i class="bi bi-play-fill"></i> Mulai Belajar</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary"><i class="bi bi-speedometer2"></i> Lihat Dashboard</a>
    </div>
</div>

<div class="section-title">
    <span class="bar"></span>
    <h4 class="mb-0">Jelajahi Modul</h4>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body">
                <div class="icon-badge"><i class="bi bi-speedometer2"></i></div>
                <h5 class="card-title">Dashboard</h5>
                <p class="card-text text-muted">Ringkasan jumlah TCode, Tabel, Project, BSP Analysis, dan progress belajar.</p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Buka Dashboard <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body">
                <div class="icon-badge"><i class="bi bi-book"></i></div>
                <h5 class="card-title">Learning</h5>
                <p class="card-text text-muted">Materi SAP MM Fundamental, Master Data, Procurement Process, Inventory Management, Invoice Verification, dan Reporting.</p>
                <a href="{{ route('learning.index') }}" class="btn btn-primary btn-sm">Mulai Belajar <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body">
                <div class="icon-badge"><i class="bi bi-terminal"></i></div>
                <h5 class="card-title">TCode Repository</h5>
                <p class="card-text text-muted">Daftar transaksi SAP MM seperti ME51N, ME21N, MIGO, MIRO beserta tabel terkait dan flow proses.</p>
                <a href="{{ route('tcodes.index') }}" class="btn btn-primary btn-sm">Lihat TCode <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body">
                <div class="icon-badge"><i class="bi bi-table"></i></div>
                <h5 class="card-title">Tables</h5>
                <p class="card-text text-muted">Repository tabel SAP seperti EBAN, EKKO, EKPO, MARA, MAKT, MARD, EKBE.</p>
                <a href="{{ route('tables.index') }}" class="btn btn-primary btn-sm">Lihat Tabel <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body">
                <div class="icon-badge"><i class="bi bi-folder2-open"></i></div>
                <h5 class="card-title">Projects</h5>
                <p class="card-text text-muted">Dokumentasi project: PR ROTO, Release Strategy, Vendor Management, Inventory.</p>
                <span class="badge bg-secondary">Segera Hadir</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body">
                <div class="icon-badge"><i class="bi bi-diagram-2"></i></div>
                <h5 class="card-title">Cross-Module Integration</h5>
                <p class="card-text text-muted">Integrasi MM dengan FI, SD, PP, dan WM: diagram alur, penjelasan detail, TCode &amp; tabel terkait.</p>
                <a href="{{ route('integration.index') }}" class="btn btn-primary btn-sm">Lihat Integrasi <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body">
                <div class="icon-badge"><i class="bi bi-search"></i></div>
                <h5 class="card-title">Search</h5>
                <p class="card-text text-muted">Cari TCode atau Tabel SAP berdasarkan kode atau nama secara instan.</p>
                <a href="{{ route('search') }}" class="btn btn-primary btn-sm">Buka Search <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body">
                <div class="icon-badge"><i class="bi bi-diagram-3"></i></div>
                <h5 class="card-title">MM Flowchart</h5>
                <p class="card-text text-muted">Diagram alur end-to-end Procurement SAP MM: dari Master Data, PR, PO, Goods Receipt, Invoice hingga Payment.</p>
                <a href="{{ route('flow.index') }}" class="btn btn-primary btn-sm">Lihat Flowchart <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body">
                <div class="icon-badge"><i class="bi bi-database"></i></div>
                <h5 class="card-title">ERD Database</h5>
                <p class="card-text text-muted">Diagram Entity Relationship lengkap antar tabel SAP MM (MARA, MAKT, MARD, EBAN, EKKO, EKPO) beserta field, key, dan relasinya.</p>
                <a href="{{ route('erd.index') }}" class="btn btn-primary btn-sm">Lihat ERD <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection
