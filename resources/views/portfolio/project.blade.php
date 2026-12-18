@extends('layouts.app')

@section('title', $project->title)

@section('content')
    <article class="project-detail">
        <a href="{{ route('portfolio.projects') }}" class="back-link">← Kembali ke project</a>

        <header class="page-heading mt-3">
            <h1 class="display-6">{{ $project->title }}</h1>
            <p class="text-muted mb-2">
            {{ $project->project_date ?: $project->created_at->format('d M Y') }}
            @if ($project->is_featured)
                <span class="badge text-bg-light border ms-2">Unggulan</span>
            @endif
            </p>
        </header>

        @if ($project->category || $project->technologies->isNotEmpty())
            <div class="d-flex flex-wrap gap-2 mb-3">
                @if ($project->category)
                    <span class="badge rounded-pill text-bg-light border">{{ $project->category->name }}</span>
                @endif
                @foreach ($project->technologies as $technology)
                    <span class="badge rounded-pill text-bg-light border">{{ $technology->name }}</span>
                @endforeach
            </div>
        @endif

        @if ($project->short_description)
            <p class="project-summary">{{ $project->short_description }}</p>
        @endif

        @if ($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                 alt="{{ $project->title }}" class="img-fluid project-cover mb-4">
        @endif

        <div class="project-description">{{ $project->description }}</div>

        <div class="d-flex gap-2 mb-4">
            @if ($project->project_url)
                <a href="{{ $project->project_url }}" class="btn btn-primary"
                   target="_blank" rel="noopener noreferrer">Buka Project</a>
            @endif
            @if ($project->repository_url)
                <a href="{{ $project->repository_url }}" class="btn btn-outline-secondary"
                   target="_blank" rel="noopener noreferrer">Lihat Repository</a>
            @endif
        </div>

        @if ($project->images->isNotEmpty())
            <h2 class="h4 mt-5 mb-3">Gallery</h2>
            <div class="row g-3">
                @foreach ($project->images as $image)
                    <figure class="col-sm-6 col-lg-4">
                        <img src="{{ asset('storage/' . $image->image) }}"
                             alt="{{ $image->caption ?: $project->title }}"
                            class="img-fluid rounded w-100 gallery-image">
                        @if ($image->caption)
                            <figcaption class="text-muted small mt-1">{{ $image->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @endif
    </article>
@endsection
