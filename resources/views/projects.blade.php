@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <header class="page-heading">
        <h1 class="h3">Project</h1>
        <p class="mb-0">Jelajahi project berdasarkan kategori atau teknologi.</p>
    </header>

    <form method="GET" action="{{ route('portfolio.projects') }}" class="row g-3 filter-panel">
        <div class="col-md-4">
            <label for="search" class="form-label">Cari project</label>
            <input type="search" id="search" name="search" class="form-control"
                   value="{{ request('search') }}" maxlength="200">
        </div>
        <div class="col-md-3">
            <label for="category" class="form-label">Kategori</label>
            <select id="category" name="category" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}"
                            @selected(request('category') === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="technology" class="form-label">Teknologi</label>
            <select id="technology" name="technology" class="form-select">
                <option value="">Semua teknologi</option>
                @foreach ($technologies as $technology)
                    <option value="{{ $technology->slug }}"
                            @selected(request('technology') === $technology->slug)>
                        {{ $technology->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label for="sort" class="form-label">Urutkan</label>
            <select id="sort" name="sort" class="form-select">
                <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
                <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
                <option value="az" @selected(request('sort') === 'az')>Judul A–Z</option>
            </select>
        </div>
        <div class="col-12 d-flex gap-2 pt-1">
            <button type="submit" class="btn btn-primary">Terapkan filter</button>
            <a href="{{ route('portfolio.projects') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <p class="text-muted small mb-3">{{ $projects->total() }} project ditemukan</p>
    @if (request()->filled('search') || request()->filled('category') || request()->filled('technology') || request()->filled('sort'))
        <div class="active-filters" aria-label="Filter yang sedang diterapkan">
            @if (request()->filled('search'))
                <span class="filter-chip">Kata kunci: {{ request('search') }}</span>
            @endif
            @if (request()->filled('category'))
                <span class="filter-chip">Kategori: {{ $categories->firstWhere('slug', request('category'))?->name ?? request('category') }}</span>
            @endif
            @if (request()->filled('technology'))
                <span class="filter-chip">Teknologi: {{ $technologies->firstWhere('slug', request('technology'))?->name ?? request('technology') }}</span>
            @endif
            @if (request()->filled('sort'))
                <span class="filter-chip">Urutan: {{ ['terbaru' => 'Terbaru', 'terlama' => 'Terlama', 'az' => 'Judul A–Z'][request('sort')] ?? request('sort') }}</span>
            @endif
        </div>
    @endif

    <div class="project-grid {{ $projects->count() === 1 ? 'is-single' : '' }}">
        @forelse ($projects as $project)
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
                    <h2 class="h5 card-title">
                        <a href="{{ route('portfolio.projects.show', ['project' => $project->slug]) }}">{{ $project->title }}</a>
                    </h2>
                    <p class="card-text text-muted">
                        {{ \Illuminate\Support\Str::limit($project->short_description ?: $project->description, 120) }}
                    </p>
                    <p class="project-meta mb-2">
                        {{ $project->category?->name ?? 'Tanpa kategori' }}
                        @if ($project->technologies->isNotEmpty())
                            · {{ $project->technologies->pluck('name')->join(', ') }}
                        @endif
                    </p>
                    <a href="{{ route('portfolio.projects.show', ['project' => $project->slug]) }}"
                       class="project-detail-link mt-auto">Lihat detail <span aria-hidden="true">→</span></a>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h2 class="h5">Tidak ada project yang cocok</h2>
                <p class="text-muted mb-3">Coba ubah kata kunci atau hapus filter yang dipilih.</p>
                <a href="{{ route('portfolio.projects') }}" class="btn btn-outline-primary btn-sm">Hapus semua filter</a>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $projects->links() }}
    </div>
@endsection
