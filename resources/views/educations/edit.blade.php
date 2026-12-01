@extends('layouts.app')

@section('title', 'Edit Education')

@section('content')
    <h1 class="h3 mb-3">Edit Education</h1>

    <form action="{{ route('educations.update', $education) }}" method="POST" class="col-md-6">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="institution" class="form-label">Institusi</label>
            <input type="text" name="institution" id="institution" required maxlength="150"
                   value="{{ old('institution', $education->institution) }}"
                   class="form-control @error('institution') is-invalid @enderror">
            @error('institution')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="degree" class="form-label">Jenjang / Jurusan</label>
            <input type="text" name="degree" id="degree" required maxlength="150"
                   value="{{ old('degree', $education->degree) }}"
                   class="form-control @error('degree') is-invalid @enderror">
            @error('degree')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="period" class="form-label">Periode</label>
            <input type="text" name="period" id="period" required maxlength="100"
                   value="{{ old('period', $education->period) }}"
                   class="form-control @error('period') is-invalid @enderror">
            @error('period')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="sort_order" class="form-label">Urutan</label>
            <input type="number" name="sort_order" id="sort_order" min="0"
                   value="{{ old('sort_order', $education->sort_order) }}"
                   class="form-control @error('sort_order') is-invalid @enderror">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" id="description" rows="3"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $education->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('educations.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection

