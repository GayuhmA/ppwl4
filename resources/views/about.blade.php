@extends('layouts.app')

@section('title', 'Tentang Saya')

@section('content')
    <h1 class="h3 mb-3">Tentang Saya</h1>
    <p class="text-muted mb-4">Ini adalah halaman tentang saya.</p>

    <h2 class="h4 mb-3">Pengalaman (Experiences)</h2>
    <div class="row g-3">
        @forelse ($experiences as $experience)
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h3 class="h5 mb-1">{{ $experience->title }}</h3>
                                <p class="text-muted mb-2">{{ $experience->organization }}</p>
                            </div>
                            <span class="badge text-bg-secondary">{{ $experience->period }}</span>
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
