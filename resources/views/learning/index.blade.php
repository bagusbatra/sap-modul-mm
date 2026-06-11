@extends('layouts.app')

@section('title', 'Learning - SAP MM Learning Portal')

@section('content')
<div class="section-title">
    <span class="bar"></span>
    <h1 class="mb-0 h3">Learning</h1>
</div>
<p class="text-muted mb-4">Materi pembelajaran SAP Material Management, dari konsep dasar hingga business process.</p>

@forelse ($topics as $category => $items)
    <div class="mb-4">
        <h6 class="text-uppercase text-info mb-3" style="letter-spacing:.08em;">
            <i class="bi bi-folder2"></i> {{ $category }}
        </h6>
        <div class="row g-3">
            @foreach ($items as $topic)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('learning.show', $topic->slug) }}" class="text-decoration-none">
                        <div class="card feature-card h-100">
                            <div class="card-body d-flex align-items-start gap-3">
                                <div class="icon-badge mb-0 flex-shrink-0"><i class="bi bi-journal-text"></i></div>
                                <div>
                                    <h6 class="mb-1 text-white">{{ $topic->title }}</h6>
                                    <span class="text-muted small">Baca materi <i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@empty
    <p class="text-muted">Belum ada materi.</p>
@endforelse
@endsection
