@extends('layouts.app')

@section('title', 'Detail Pesan: ' . ($contact->subject ?? 'Tanpa Subjek'))

@section('content')
<div class="mb-3">
    <a href="{{ route('contacts.index') }}" class="btn btn-sm btn-outline-secondary">&larr; Kembali ke Daftar Pesan</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1">{{ $contact->subject ?? '(Tanpa Subjek)' }}</h4>
            <div class="text-muted small">
                Dari: <strong>{{ $contact->name }}</strong> &lt;{{ $contact->email }}&gt;
            </div>
        </div>
        <div>
            <span class="badge text-bg-success">Sudah dibaca</span>
            <span class="text-muted small ms-2">{{ $contact->created_at->format('d M Y, H:i') }}</span>
        </div>
    </div>
    <div class="card-body py-4">
        <h6 class="text-muted mb-2">Isi Pesan:</h6>
        <div class="p-3 bg-light rounded border" style="white-space: pre-wrap; font-size: 1.05rem;">{{ $contact->message }}</div>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <a href="mailto:{{ $contact->email }}?subject=Re: {{ rawurlencode($contact->subject ?? '') }}" class="btn btn-primary">
            Balas via Email
        </a>
        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>
@endsection

