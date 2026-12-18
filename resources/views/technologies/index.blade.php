@extends('layouts.app')

@section('title', 'Kelola Technologies')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Kelola Technologies</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">Tambah Technology</div>
        <div class="card-body">
            <form action="{{ route('technologies.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-8">
                    <label for="name" class="form-label">Nama Technology</label>
                    <input type="text" name="name" id="name" required maxlength="100"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Tambah Technology</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th>Jumlah Project</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($technologies as $technology)
                    <tr>
                        <td>{{ $technology->name }}</td>
                        <td><code>{{ $technology->slug }}</code></td>
                        <td>{{ $technology->projects_count }}</td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('technologies.edit', $technology) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('technologies.destroy', $technology) }}" method="POST"
                                  onsubmit="return confirm('Hapus technology ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada data technology.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

