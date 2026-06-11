@extends('layouts.app')

@section('title', 'Admin — TCode')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="mb-1"><i class="bi bi-terminal"></i> Kelola TCode</h4>
        <small class="text-muted">Total: {{ $tcodes->total() }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Admin</a>
        <a href="{{ route('admin.tcodes.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah TCode</a>
    </div>
</div>

<form class="mb-3">
    <div class="input-group">
        <input type="search" name="q" class="form-control" placeholder="Cari kode atau nama TCode..." value="{{ request('q') }}">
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
                <th>Code</th>
                <th>Name</th>
                <th>Module</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tcodes as $t)
                <tr>
                    <td><code class="text-info">{{ $t->code }}</code></td>
                    <td>{{ $t->name }}</td>
                    <td><span class="badge bg-secondary">{{ $t->module }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.tcodes.edit', $t) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.tcodes.destroy', $t) }}" style="display:inline" onsubmit="return confirm('Hapus {{ $t->code }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted text-center py-4">Belum ada data TCode.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $tcodes->links() }}
@endsection
