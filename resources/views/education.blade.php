@extends('layouts.app')

@section('title', 'Riwayat Pendidikan')

@section('content')
    <h1 class="h3 mb-3">Riwayat Pendidikan</h1>
    <p class="text-muted mb-4">Ini adalah halaman riwayat pendidikan saya.</p>

    <div class="row g-3">
        @forelse ($educations as $education)
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h2 class="h5 mb-1">{{ $education->institution }}</h2>
                                <p class="text-muted mb-2">{{ $education->degree }}</p>
                            </div>
                            <span class="badge text-bg-secondary">{{ $education->period }}</span>
                        </div>
                        @if ($education->description)
                            <p class="mb-0">{{ $education->description }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada data pendidikan.</p>
        @endforelse
    </div>
@endsection
