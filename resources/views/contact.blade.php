@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-lg shadow-sm p-6 border border-gray-200" style="max-width: 600px; margin: 0 auto;">
    <h1 class="text-3xl font-bold text-gray-900 mb-4 h3 fw-bold">Hubungi Saya</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4 alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="mb-3">
            <label for="name" class="block text-sm font-semibold mb-1 form-label fw-semibold">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2 form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="text-danger small mt-1 text-red-500 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="block text-sm font-semibold mb-1 form-label fw-semibold">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2 form-control @error('email') is-invalid @enderror">
            @error('email')
                <div class="text-danger small mt-1 text-red-500 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="subject" class="block text-sm font-semibold mb-1 form-label fw-semibold">Subjek</label>
            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="w-full border rounded px-3 py-2 form-control @error('subject') is-invalid @enderror">
            @error('subject')
                <div class="text-danger small mt-1 text-red-500 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="message" class="block text-sm font-semibold mb-1 form-label fw-semibold">Pesan</label>
            <textarea name="message" id="message" rows="5" class="w-full border rounded px-3 py-2 form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
            @error('message')
                <div class="text-danger small mt-1 text-red-500 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded btn btn-primary">Kirim Pesan</button>
    </form>
</div>
@endsection

