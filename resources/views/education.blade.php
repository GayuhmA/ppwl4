@extends('layouts.app')

@section('title', 'Riwayat Pendidikan')

@section('content')
    <header class="page-heading">
        <h1 class="h3">Pendidikan</h1>
        <p class="mb-0">Riwayat pendidikan.</p>
    </header>

    <div class="row g-3">
        @forelse ($educations as $education)
            <div class="col-12">
                <div class="card experience-card">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-2">
                            <div>
                                <h2 class="h5 mb-1">{{ $education->institution }}</h2>
                                <p class="text-muted mb-2">{{ $education->degree }}</p>
                            </div>
                            <span class="text-muted small">{{ $education->period }}</span>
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
