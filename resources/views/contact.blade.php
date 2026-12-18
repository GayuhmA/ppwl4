@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <div class="contact-layout">
        <header class="page-heading">
            <h1 class="h3">Hubungi saya</h1>
            <p class="mb-0">Kirim pesan melalui formulir berikut.</p>
        </header>

        <form action="{{ route('contact.store') }}" method="POST" class="panel contact-form">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror" autocomplete="name" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" autocomplete="email" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="subject" class="form-label">Subjek <span class="text-muted fw-normal">(opsional)</span></label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                       class="form-control @error('subject') is-invalid @enderror">
                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label for="message" class="form-label">Pesan</label>
                <textarea name="message" id="message" rows="5"
                          class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-primary">Kirim pesan</button>
        </form>
    </div>
@endsection
