@extends('layouts.app')

@section('title', 'Kelola Experiences')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Kelola Experiences</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">Tambah Experience</div>
        <div class="card-body">
            <form action="{{ route('experiences.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label for="title" class="form-label">Posisi / Judul</label>
                    <input type="text" name="title" id="title" required maxlength="150"
                           value="{{ old('title') }}"
                           class="form-control @error('title') is-invalid @enderror">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="organization" class="form-label">Organisasi / Perusahaan</label>
                    <input type="text" name="organization" id="organization" required maxlength="150"
                           value="{{ old('organization') }}"
                           class="form-control @error('organization') is-invalid @enderror">
                    @error('organization')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-2">
                    <label for="period" class="form-label">Periode</label>
                    <input type="text" name="period" id="period" required maxlength="100"
                           value="{{ old('period') }}"
                           class="form-control @error('period') is-invalid @enderror">
                    @error('period')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-2">
                    <label for="sort_order" class="form-label">Urutan</label>
                    <input type="number" name="sort_order" id="sort_order" min="0"
                           value="{{ old('sort_order', 0) }}"
                           class="form-control @error('sort_order') is-invalid @enderror">
                </div>
                <div class="col-12">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="description" rows="2"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Tambah Experience</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Posisi</th>
                    <th>Organisasi</th>
                    <th>Periode</th>
                    <th>Urutan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($experiences as $experience)
                    <tr>
                        <td>{{ $experience->title }}</td>
                        <td>{{ $experience->organization }}</td>
                        <td>{{ $experience->period }}</td>
                        <td>{{ $experience->sort_order }}</td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('experiences.edit', $experience) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('experiences.destroy', $experience) }}" method="POST"
                                  onsubmit="return confirm('Hapus experience ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada data experience.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

