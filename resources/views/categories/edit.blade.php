@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Edit Category</h1>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <form action="{{ route('categories.update', $category) }}" method="POST" class="card p-4">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama Category</label>
            <input type="text" name="name" id="name" required maxlength="100"
                   value="{{ old('name', $category->name) }}"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
@endsection

