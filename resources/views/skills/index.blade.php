@extends('layouts.app')

@section('title', 'Kelola Skills')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Kelola Skills</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">Tambah Skill</div>
        <div class="card-body">
            <form action="{{ route('skills.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label for="name" class="form-label">Nama Skill</label>
                    <input type="text" name="name" id="name" required maxlength="100"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="level" class="form-label">Level (0-100)</label>
                    <input type="number" name="level" id="level" required min="0" max="100"
                           value="{{ old('level', 80) }}"
                           class="form-control @error('level') is-invalid @enderror">
                    @error('level')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Tambah Skill</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr><th>Nama</th><th>Level</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($skills as $skill)
                    <tr>
                        <td>{{ $skill->name }}</td>
                        <td style="min-width: 180px">
                            <div class="progress" role="progressbar" aria-label="Level {{ $skill->name }}"
                                 aria-valuenow="{{ $skill->level }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: {{ $skill->level }}%">{{ $skill->level }}%</div>
                            </div>
                        </td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('skills.edit', $skill) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('skills.destroy', $skill) }}" method="POST"
                                  onsubmit="return confirm('Hapus skill ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3">Belum ada skill. Jalankan database seeder.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
