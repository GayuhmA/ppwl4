@extends('layouts.app')

@section('title', 'Edit Experience')

@section('content')
    <h1 class="h3 mb-3">Edit Experience</h1>

    <form action="{{ route('experiences.update', $experience) }}" method="POST" class="col-md-6">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Posisi / Judul</label>
            <input type="text" name="title" id="title" required maxlength="150"
                   value="{{ old('title', $experience->title) }}"
                   class="form-control @error('title') is-invalid @enderror">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="organization" class="form-label">Organisasi / Perusahaan</label>
            <input type="text" name="organization" id="organization" required maxlength="150"
                   value="{{ old('organization', $experience->organization) }}"
                   class="form-control @error('organization') is-invalid @enderror">
            @error('organization')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="period" class="form-label">Periode</label>
            <input type="text" name="period" id="period" required maxlength="100"
                   value="{{ old('period', $experience->period) }}"
                   class="form-control @error('period') is-invalid @enderror">
            @error('period')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="sort_order" class="form-label">Urutan</label>
            <input type="number" name="sort_order" id="sort_order" min="0"
                   value="{{ old('sort_order', $experience->sort_order) }}"
                   class="form-control @error('sort_order') is-invalid @enderror">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" id="description" rows="3"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $experience->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('experiences.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection

