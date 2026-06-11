@extends('layouts.app')

@section('title', 'Table Repository - SAP MM Learning Portal')

@section('content')
<div class="section-title">
    <span class="bar"></span>
    <h1 class="mb-0 h3">SAP Table Repository</h1>
</div>
<p class="text-muted mb-4">Repository tabel SAP yang sering digunakan pada modul Material Management.</p>

<div class="table-responsive">
    <table class="table table-modern align-middle">
        <thead>
            <tr>
                <th>Tabel</th>
                <th>Deskripsi</th>
                <th>Key Fields</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tables as $table)
                <tr>
                    <td><span class="code-chip">{{ $table->table_name }}</span></td>
                    <td>{{ $table->description }}</td>
                    <td class="text-muted small">{{ $table->key_fields }}</td>
                    <td class="text-end"><a href="{{ route('tables.show', $table->table_name) }}" class="btn btn-sm btn-primary">Detail <i class="bi bi-arrow-right"></i></a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
