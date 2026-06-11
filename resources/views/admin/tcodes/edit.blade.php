@extends('layouts.app')

@section('title', 'Edit TCode')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit TCode: <code class="text-info">{{ $tcode->code }}</code></h4>
    <a href="{{ route('admin.tcodes.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.tcodes.update', $tcode) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small">Code <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $tcode->code) }}" required maxlength="20">
                    @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $tcode->name) }}" required maxlength="100">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Module <span class="text-danger">*</span></label>
                    <input type="text" name="module" class="form-control @error('module') is-invalid @enderror" value="{{ old('module', $tcode->module) }}" required maxlength="10">
                    @error('module') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label small">Purpose</label>
                    <textarea name="purpose" class="form-control" rows="3">{{ old('purpose', $tcode->purpose) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small">Related Tables</label>
                    <input type="text" name="related_tables" class="form-control" value="{{ old('related_tables', $tcode->related_tables) }}">
                </div>
                <div class="col-12">
                    <label class="form-label small">Flow / Proses</label>
                    <textarea name="flow" class="form-control" rows="4">{{ old('flow', $tcode->flow) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Tips</label>
                    <textarea name="tips" class="form-control" rows="3">{{ old('tips', $tcode->tips) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Common Error</label>
                    <textarea name="common_error" class="form-control" rows="3">{{ old('common_error', $tcode->common_error) }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
