@extends('layouts.app')

@section('title', 'Pesan Masuk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Pesan Masuk (Contacts)</h1>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Status</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Subjek</th>
                    <th>Waktu Kirim</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $contact)
                    <tr class="{{ !$contact->is_read ? 'table-warning fw-semibold' : '' }}">
                        <td>
                            @if ($contact->is_read)
                                <span class="badge text-bg-secondary">Sudah dibaca</span>
                            @else
                                <span class="badge text-bg-warning">Belum dibaca</span>
                            @endif
                        </td>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->subject ?? '-' }}</td>
                        <td>{{ $contact->created_at->diffForHumans() }} ({{ $contact->created_at->format('d M Y H:i') }})</td>
                        <td>
                            <a href="{{ route('contacts.show', $contact) }}" class="btn btn-sm btn-outline-primary">
                                Buka Pesan
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada pesan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($contacts->hasPages())
        <div class="card-footer bg-white">
            {{ $contacts->links() }}
        </div>
    @endif
</div>
@endsection

