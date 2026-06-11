@extends('layouts.app')

@section('title', 'Search - SAP MM Learning Portal')

@section('content')
<div class="section-title">
    <span class="bar"></span>
    <h1 class="mb-0 h3">Search</h1>
</div>

<form class="row g-2 mb-4" method="get" action="{{ route('search') }}">
    <div class="col-auto flex-grow-1 position-relative app-search">
        <i class="bi bi-search"></i>
        <input type="search" name="q" class="form-control" placeholder="Cari TCode atau Tabel..." value="{{ $query }}" style="min-width: 100%;">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
    </div>
</form>

@if ($query !== '')
    <h6 class="text-uppercase text-info mb-3" style="letter-spacing:.08em;"><i class="bi bi-terminal"></i> TCode</h6>
    @forelse ($tcodes as $tcode)
        <a href="{{ route('tcodes.show', $tcode->code) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
            <span class="code-chip">{{ $tcode->code }}</span> <span>{{ $tcode->name }}</span>
        </a>
    @empty
        <p class="text-muted">Tidak ada TCode yang cocok.</p>
    @endforelse

    <h6 class="text-uppercase text-info mb-3 mt-4" style="letter-spacing:.08em;"><i class="bi bi-table"></i> Tables</h6>
    @forelse ($tables as $table)
        <a href="{{ route('tables.show', $table->table_name) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
            <span class="code-chip">{{ $table->table_name }}</span> <span>{{ $table->description }}</span>
        </a>
    @empty
        <p class="text-muted">Tidak ada Tabel yang cocok.</p>
    @endforelse
@else
    <div class="card">
        <div class="card-body text-center text-muted py-5">
            <i class="bi bi-search fs-1 d-block mb-2"></i>
            Masukkan kata kunci untuk mencari TCode atau Tabel.
        </div>
    </div>
@endif
@endsection
