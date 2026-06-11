@extends('layouts.app')

@section('title', 'Edit Tabel SAP')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Tabel: <code class="text-info">{{ $table->table_name }}</code></h4>
    <a href="{{ route('admin.tables.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.tables.update', $table) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small">Table Name <span class="text-danger">*</span></label>
                    <input type="text" name="table_name" class="form-control @error('table_name') is-invalid @enderror" value="{{ old('table_name', $table->table_name) }}" required maxlength="20">
                    @error('table_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Description</label>
                    <input type="text" name="description" class="form-control" value="{{ old('description', $table->description) }}" maxlength="200">
                </div>
                <div class="col-12">
                    <label class="form-label small">Key Fields</label>
                    <textarea name="key_fields" class="form-control" rows="3">{{ old('key_fields', $table->key_fields) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small">Important Fields</label>
                    <textarea name="important_fields" class="form-control" rows="3">{{ old('important_fields', $table->important_fields) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small">Relations</label>
                    <textarea name="relations" class="form-control" rows="3">{{ old('relations', $table->relations) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small">Sample Query</label>
                    <textarea name="sample_query" class="form-control" rows="3">{{ old('sample_query', $table->sample_query) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small">Business Purpose</label>
                    <textarea name="business_purpose" class="form-control" rows="4">{{ old('business_purpose', $table->business_purpose) }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
