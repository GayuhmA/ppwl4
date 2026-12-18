@extends('layouts.app')

@section('title', 'Edit Technology')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Edit Technology</h1>
        <a href="{{ route('technologies.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <form action="{{ route('technologies.update', $technology) }}" method="POST" class="card p-4">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama Technology</label>
            <input type="text" name="name" id="name" required maxlength="100"
                   value="{{ old('name', $technology->name) }}"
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

