@extends('layouts.app')

@section('title', 'Admin — Tabel SAP')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="mb-1"><i class="bi bi-table"></i> Kelola Tabel SAP</h4>
        <small class="text-muted">Total: {{ $tables->total() }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Admin</a>
        <a href="{{ route('admin.tables.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah Tabel</a>
    </div>
</div>

<form class="mb-3">
    <div class="input-group">
        <input type="search" name="q" class="form-control" placeholder="Cari nama atau deskripsi tabel..." value="{{ request('q') }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>

@if (session('status'))
    <div class="alert alert-success py-2 small">{{ session('status') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-dark table-hover align-middle">
        <thead>
            <tr>
                <th>Table Name</th>
                <th>Description</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tables as $t)
                <tr>
                    <td><code class="text-info">{{ $t->table_name }}</code></td>
                    <td class="text-muted small">{{ Str::limit($t->description, 60) }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.tables.edit', $t) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.tables.destroy', $t) }}" style="display:inline" onsubmit="return confirm('Hapus {{ $t->table_name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-muted text-center py-4">Belum ada data tabel.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $tables->links() }}
@endsection
