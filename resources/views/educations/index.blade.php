@extends('layouts.app')

@section('title', 'Kelola Educations')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Kelola Educations</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">Tambah Education</div>
        <div class="card-body">
            <form action="{{ route('educations.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label for="institution" class="form-label">Institusi</label>
                    <input type="text" name="institution" id="institution" required maxlength="150"
                           value="{{ old('institution') }}"
                           class="form-control @error('institution') is-invalid @enderror">
                    @error('institution')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="degree" class="form-label">Jenjang / Jurusan</label>
                    <input type="text" name="degree" id="degree" required maxlength="150"
                           value="{{ old('degree') }}"
                           class="form-control @error('degree') is-invalid @enderror">
                    @error('degree')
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
                    <button type="submit" class="btn btn-primary">Tambah Education</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Institusi</th>
                    <th>Jenjang / Jurusan</th>
                    <th>Periode</th>
                    <th>Urutan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($educations as $education)
                    <tr>
                        <td>{{ $education->institution }}</td>
                        <td>{{ $education->degree }}</td>
                        <td>{{ $education->period }}</td>
                        <td>{{ $education->sort_order }}</td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('educations.edit', $education) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('educations.destroy', $education) }}" method="POST"
                                  onsubmit="return confirm('Hapus education ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada data education.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

