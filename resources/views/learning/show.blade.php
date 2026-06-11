@extends('layouts.app')

@section('title', $topic->title.' - Learning - SAP MM Learning Portal')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('learning.index') }}">Learning</a></li>
        <li class="breadcrumb-item">{{ $topic->category }}</li>
        <li class="breadcrumb-item active">{{ $topic->title }}</li>
    </ol>
</nav>

<div class="section-title">
    <span class="bar"></span>
    <h1 class="mb-0 h3">{{ $topic->title }}</h1>
</div>
<span class="badge bg-primary mb-3"><i class="bi bi-folder2"></i> {{ $topic->category }}</span>

<div class="card">
    <div class="card-body">
        <div class="learning-content" style="white-space: pre-wrap; line-height: 1.8;">{{ $topic->content }}</div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-4 gap-2 flex-wrap">
    @if ($prevTopic)
        <a href="{{ route('learning.show', $prevTopic->slug) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Sebelumnya: {{ $prevTopic->title }}</a>
    @else
        <div></div>
    @endif
    <a href="{{ route('learning.index') }}" class="btn btn-outline-primary"><i class="bi bi-grid"></i> Semua Materi</a>
    @if ($nextTopic)
        <a href="{{ route('learning.show', $nextTopic->slug) }}" class="btn btn-primary">Lanjut Materi: {{ $nextTopic->title }} <i class="bi bi-arrow-right"></i></a>
    @else
        <a href="{{ route('learning.index') }}" class="btn btn-success">Selesai <i class="bi bi-check-circle"></i></a>
    @endif
</div>
@endsection
