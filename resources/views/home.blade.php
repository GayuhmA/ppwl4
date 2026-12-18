@extends('layouts.app')

@section('title', 'Home Portfolio')

@section('content')
    <header class="page-heading">
        <p class="text-uppercase small fw-semibold text-primary mb-2">Portfolio</p>
        <h1 class="display-6 mb-2">Project dan karya yang saya kerjakan</h1>
        <p class="page-intro mb-3">Jelajahi project, teknologi yang digunakan, dan keterampilan yang saya kembangkan.</p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('portfolio.projects') }}" class="btn btn-primary">Jelajahi project</a>
            <a href="{{ route('contact') }}" class="btn btn-outline-secondary">Hubungi saya</a>
        </div>
    </header>

    <section class="section-block">
        <div class="section-heading">
            <h2>Project unggulan</h2>
            <a href="{{ route('portfolio.projects') }}" class="btn btn-sm btn-outline-primary">Lihat semua project</a>
        </div>

        <div class="project-grid {{ $featured->count() === 1 ? 'is-single' : '' }}">
            @forelse ($featured as $project)
                <article class="card project-card h-100">
                    <a class="project-card-media" href="{{ route('portfolio.projects.show', ['project' => $project->slug]) }}"
                       aria-label="Lihat detail {{ $project->title }}">
                        @if ($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="">
                        @else
                            <span class="project-placeholder" aria-hidden="true">Preview project</span>
                        @endif
                    </a>
                    <div class="card-body d-flex flex-column">
                        @if ($project->category)
                            <p class="project-meta">{{ $project->category->name }}</p>
                        @endif
                        <h3 class="h5 card-title">
                            <a href="{{ route('portfolio.projects.show', ['project' => $project->slug]) }}">
                                {{ $project->title }}
                            </a>
                        </h3>
                        <p class="card-text text-muted">
                            {{ \Illuminate\Support\Str::limit($project->short_description ?: $project->description, 160) }}
                        </p>
                        <a href="{{ route('portfolio.projects.show', ['project' => $project->slug]) }}"
                           class="project-detail-link mt-auto">Lihat detail <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <h3 class="h5">Project unggulan belum tersedia</h3>
                    <p class="text-muted mb-3">Lihat semua project yang sudah dipublikasikan.</p>
                    <a href="{{ route('portfolio.projects') }}" class="btn btn-outline-primary btn-sm">Lihat semua project</a>
                </div>
            @endforelse
        </div>
    </section>

    <section class="section-block">
        <div class="section-heading"><h2>Keahlian</h2></div>
        <div class="skill-grid">
            @forelse ($skills as $skill)
                <div class="card skill-card h-100">
                    <div class="d-flex justify-content-between mb-2">
                        <strong>{{ $skill->name }}</strong>
                        <span class="text-muted small">{{ $skill->level }}%</span>
                    </div>
                    <div class="progress" role="progressbar" aria-label="Level {{ $skill->name }}"
                         aria-valuenow="{{ $skill->level }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: {{ $skill->level }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Belum ada data skill.</p>
            @endforelse
        </div>
    </section>
@endsection
