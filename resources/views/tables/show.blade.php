@extends('layouts.app')

@section('title', $table->table_name.' - Tables - SAP MM Learning Portal')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('tables.index') }}">Tables</a></li>
        <li class="breadcrumb-item active">{{ $table->table_name }}</li>
    </ol>
</nav>

<div class="d-flex align-items-center gap-3 mb-1">
    <span class="code-chip fs-5">{{ $table->table_name }}</span>
</div>
<h1 class="h3 mb-4">{{ $table->description }}</h1>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-key"></i> Key Fields</div>
            <div class="card-body">{{ $table->key_fields }}</div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-list-check"></i> Field Penting</div>
            <div class="card-body">{{ $table->important_fields }}</div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-diagram-2"></i> Relasi</div>
            <div class="card-body"><pre class="mb-0">{{ $table->relations }}</pre></div>
        </div>
    </div>

    <div class="col-md-6">
        @if ($table->sample_query)
            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-code-square"></i> Sample Query</div>
                <div class="card-body"><pre class="mb-0">{{ $table->sample_query }}</pre></div>
            </div>
        @endif

        @if ($table->business_purpose)
            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-briefcase"></i> Business Purpose</div>
                <div class="card-body">{{ $table->business_purpose }}</div>
            </div>
        @endif
    </div>
</div>

<a href="{{ route('tables.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Tables</a>
@endsection
