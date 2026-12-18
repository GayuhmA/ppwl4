@extends('layouts.app')

@section('title', 'Tentang Saya')

@section('content')
    <header class="page-heading">
        <h1 class="h3">Tentang saya</h1>
        <p class="mb-0">Pengalaman dan perjalanan profesional.</p>
    </header>

    <div class="row g-3">
        @forelse ($experiences as $experience)
            <div class="col-12">
                <div class="card experience-card">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-2">
                            <div>
                                <h3 class="h5 mb-1">{{ $experience->title }}</h3>
                                <p class="text-muted mb-2">{{ $experience->organization }}</p>
                            </div>
                            <span class="text-muted small">{{ $experience->period }}</span>
                        </div>
                        @if ($experience->description)
                            <p class="mb-0">{{ $experience->description }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada data pengalaman.</p>
        @endforelse
    </div>
@endsection
