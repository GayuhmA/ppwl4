@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <header class="page-heading">
        <h1 class="h3">Dashboard</h1>
        <p class="mb-0">Ringkasan portfolio dan aktivitas terbaru.</p>
    </header>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl">
            <x-stat-card label="Total project" :value="$totalProjects" />
        </div>
        <div class="col-sm-6 col-xl">
            <x-stat-card label="Total kategori" :value="$totalCategories" />
        </div>
        <div class="col-sm-6 col-xl">
            <x-stat-card label="Total tag / teknologi" :value="$totalTechnologies" />
        </div>
        <div class="col-sm-6 col-xl">
            <x-stat-card label="Project terbaru" :value="$newestProject" />
        </div>
        <div class="col-sm-6 col-xl">
            <x-stat-card label="Pesan belum dibaca" :value="$unreadMessages" />
        </div>
    </div>

    @if (auth()->user()->role === 'admin')
        <section class="panel dashboard-ops mb-4" aria-label="Status operasional">
            <div><span class="text-muted">Published</span><strong>{{ $publishedProjects }}</strong></div>
            <div><span class="text-muted">Draft</span><strong>{{ $draftProjects }}</strong></div>
            <div><span class="text-muted">Gambar galeri</span><strong>{{ $totalGalleryImages }}</strong></div>
            <div><span class="text-muted">Pesan masuk</span><strong>{{ $totalMessages }}</strong></div>
            <div><span class="text-muted">Job Pending</span><strong>{{ $pendingJobs }}</strong></div>
            <div><span class="text-muted">Job Failed</span><strong>{{ $failedJobs }}</strong></div>
        </section>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <section class="panel p-3 p-md-4 h-100">
            <h2 class="h5 mb-3">Project per kategori</h2>
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr><th>Kategori</th><th>Jumlah Project</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->projects_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            </section>
        </div>
        @if (auth()->user()->role === 'admin')
            <div class="col-lg-6">
                <section class="panel p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Status Cache Portfolio</h2>
                    <form action="{{ route('admin.cache.clear') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">Bersihkan Semua Cache</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 align-middle">
                        <thead>
                            <tr><th>Cache Key</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($cacheStatuses as $key => $isCached)
                                <tr>
                                    <td><code>{{ $key }}</code></td>
                                    <td>
                                        <span class="badge {{ $isCached ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $isCached ? 'HIT (Tersimpan)' : 'MISS (Kosong)' }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.cache.clear') }}" method="POST" class="m-0">
                                            @csrf
                                            <input type="hidden" name="key" value="{{ $key }}">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Bersihkan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                </section>
            </div>
        @endif
    </div>

    <h2 class="h5 mb-3">5 project terbaru</h2>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Gallery</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestProjects as $project)
                    <tr>
                        <td>{{ $project->title }}</td>
                        <td>{{ $project->category?->name ?? 'Tanpa kategori' }}</td>
                        <td>
                            <span class="badge {{ $project->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>
                        <td>{{ $project->images_count }} gambar</td>
                        <td>{{ $project->created_at->format('d M Y') }}</td>
                        <td>
                            @if (auth()->user()->email === 'admin@example.com')
                                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-info">Kelola</a>
                            @else
                                <a href="{{ route('portfolio.projects.show', ['project' => $project->slug]) }}" class="btn btn-sm btn-info">Detail</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada project.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
