@extends('layouts.app')

@section('title', 'Home Portfolio')

@section('content')
    <h1 class="h3 mb-3">Selamat Datang</h1>
    <p class="text-muted mb-4">Ini adalah halaman home portfolio saya.</p>

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Project Unggulan</h2>
            <a href="{{ route('portfolio.projects') }}" class="btn btn-sm btn-outline-primary">Semua Project</a>
        </div>

        <div class="row g-4">
            @forelse ($featured as $project)
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 shadow-sm">
                        @if ($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                 alt="{{ $project->title }}" class="card-img-top"
                                 style="height: 200px; object-fit: cover">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title">{{ $project->title }}</h3>
                            @if ($project->category)
                                <p class="small text-muted mb-2">Kategori: {{ $project->category->name }}</p>
                            @endif
                            <p class="card-text text-muted">
                                {{ \Illuminate\Support\Str::limit($project->short_description ?: $project->description, 120) }}
                            </p>
                            <a href="{{ route('portfolio.projects.show', ['project' => $project->slug]) }}"
                               class="btn btn-primary btn-sm mt-auto align-self-start">Lihat Project</a>
                        </div>
                    </article>
                </div>
            @empty
                <p class="text-muted">Belum ada project unggulan.</p>
            @endforelse
        </div>
    </section>

    <section>
        <h2 class="h4 mb-3">Skills</h2>
        <div class="row g-3">
            @forelse ($skills as $skill)
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-1">
                                <strong>{{ $skill->name }}</strong>
                                <span>{{ $skill->level }}%</span>
                            </div>
                            <div class="progress" role="progressbar" aria-label="Level {{ $skill->name }}"
                                 aria-valuenow="{{ $skill->level }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: {{ $skill->level }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Belum ada data skill.</p>
            @endforelse
        </div>
    </section>
@endsection
