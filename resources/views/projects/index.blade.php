@extends('layouts.app')

@section('title', 'Daftar Project')

@section('content')
    <header class="page-heading d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3">
        <div>
            <h1 class="h3">Kelola project</h1>
            <p class="mb-0">Cari dan perbarui project portfolio.</p>
        </div>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">Tambah project</a>
    </header>

    <form action="{{ route('projects.index') }}" method="GET" class="row g-3 filter-panel">
        <div class="col-sm-4">
            <label for="search" class="form-label">Cari judul</label>
            <input type="search" name="search" id="search" class="form-control"
                value="{{ old('search', $search) }}" maxlength="200">
            @error('search')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-sm-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="">Semua status</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
                <option value="published" @selected($status === 'published')>Published</option>
            </select>
            @error('status')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-sm-2">
            <label for="per_page" class="form-label">Data per halaman</label>
            <select name="per_page" id="per_page" class="form-select">
                @foreach ([5, 10, 25] as $size)
                    <option value="{{ $size }}" @selected($perPage == $size)>{{ $size }}</option>
                @endforeach
            </select>
            @error('per_page')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-sm-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col">No.</th>
                    <th scope="col">Thumbnail</th>
                    <th scope="col">Judul Project</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($projects as $project)
                    <tr>
                        <td>{{ $projects->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($project->thumbnail)
                                <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                     alt="{{ $project->title }}" width="80" height="60"
                                     class="rounded object-fit-cover">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $project->title }}</td>
                        <td>{{ $project->category?->name ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $project->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>
                        <td><a href="{{ route('projects.show', $project) }}">Lihat Detail</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            @if ($projects->total() > 0)
                                Tidak ada data pada halaman ini.
                            @elseif ($search !== '' || $status !== '')
                                Tidak ada project yang cocok.
                            @else
                                Belum ada data project.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p>
        Halaman: {{ $projects->currentPage() }} dari {{ $projects->lastPage() }}<br>
        Jumlah Data: {{ $projects->total() }}<br>
        Data Per Halaman: {{ $projects->perPage() }}
    </p>

    {{ $projects->links() }}
@endsection
