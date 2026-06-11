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

<a href="{{ route('learning.index') }}" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left"></i> Kembali ke Learning</a>
@endsection
