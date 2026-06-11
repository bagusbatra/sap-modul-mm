@extends('layouts.app')

@section('title', $tcode->code.' - TCode - SAP MM Learning Portal')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('tcodes.index') }}">TCode</a></li>
        <li class="breadcrumb-item active">{{ $tcode->code }}</li>
    </ol>
</nav>

<div class="d-flex align-items-center gap-3 mb-1">
    <span class="code-chip fs-5">{{ $tcode->code }}</span>
    <span class="badge bg-secondary">{{ $tcode->module }}</span>
</div>
<h1 class="h3 mb-4">{{ $tcode->name }}</h1>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-bullseye"></i> Tujuan</div>
            <div class="card-body">{{ $tcode->purpose }}</div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-table"></i> Tabel Terkait</div>
            <div class="card-body d-flex flex-wrap gap-2">
                @foreach (explode(',', $tcode->related_tables) as $table)
                    @php($table = trim($table))
                    <a href="{{ route('tables.show', $table) }}" class="badge bg-primary text-decoration-none">{{ $table }}</a>
                @endforeach
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-diagram-2"></i> Flow</div>
            <div class="card-body"><pre class="mb-0">{{ $tcode->flow }}</pre></div>
        </div>
    </div>

    <div class="col-md-6">
        @if ($tcode->tips)
            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-lightbulb"></i> Tips</div>
                <div class="card-body">{{ $tcode->tips }}</div>
            </div>
        @endif

        @if ($tcode->common_error)
            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-exclamation-triangle"></i> Common Error</div>
                <div class="card-body">{{ $tcode->common_error }}</div>
            </div>
        @endif
    </div>
</div>

<a href="{{ route('tcodes.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali ke TCode</a>
@endsection
