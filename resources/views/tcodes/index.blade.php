@extends('layouts.app')

@section('title', 'TCode Repository - SAP MM Learning Portal')

@section('content')
<div class="section-title">
    <span class="bar"></span>
    <h1 class="mb-0 h3">TCode Repository</h1>
</div>
<p class="text-muted mb-4">Daftar transaksi (TCode) SAP MM beserta tujuan, tabel terkait, dan flow proses.</p>

<div class="table-responsive">
    <table class="table table-modern align-middle">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Modul</th>
                <th>Tabel Terkait</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tcodes as $tcode)
                <tr>
                    <td><span class="code-chip">{{ $tcode->code }}</span></td>
                    <td>{{ $tcode->name }}</td>
                    <td><span class="badge bg-secondary">{{ $tcode->module }}</span></td>
                    <td class="text-muted small">{{ $tcode->related_tables }}</td>
                    <td class="text-end"><a href="{{ route('tcodes.show', $tcode->code) }}" class="btn btn-sm btn-primary">Detail <i class="bi bi-arrow-right"></i></a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
