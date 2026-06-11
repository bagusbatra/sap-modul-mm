@extends('layouts.app')

@section('title', 'Admin — Learning Topics')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="mb-1"><i class="bi bi-journal-text"></i> Kelola Materi Learning</h4>
        <small class="text-muted">Total: {{ $topics->total() }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Admin</a>
        <a href="{{ route('admin.learning.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah Topik</a>
    </div>
</div>

<form class="mb-3">
    <div class="input-group">
        <input type="search" name="q" class="form-control" placeholder="Cari judul atau kategori..." value="{{ request('q') }}">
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
                <th>#</th>
                <th>Category</th>
                <th>Title</th>
                <th>Slug</th>
                <th>Order</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($topics as $t)
                <tr>
                    <td class="text-muted small">{{ $t->id }}</td>
                    <td><span class="badge bg-info text-dark">{{ $t->category }}</span></td>
                    <td>{{ $t->title }}</td>
                    <td><code class="small text-muted">{{ $t->slug }}</code></td>
                    <td><span class="badge bg-secondary">{{ $t->category_order }}.{{ $t->order }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.learning.edit', $t) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.learning.destroy', $t) }}" style="display:inline" onsubmit="return confirm('Hapus {{ $t->title }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted text-center py-4">Belum ada materi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $topics->links() }}
@endsection
