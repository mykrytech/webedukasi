@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.contacts.index') }}">Pesan Masuk</a></li>
    <li class="breadcrumb-item active" aria-current="page">Detail</li>
@endsection

@section('content')
<div class="admin-card" style="max-width:700px">
    <a href="{{ route('admin.contacts.index') }}" class="text-decoration-none mb-3 d-inline-block"><i class="fa-solid fa-arrow-left"></i> Kembali</a>

    <h5 class="fw-700">{{ $contact->subject }}</h5>
    <p class="text-muted mb-4">
        Dari <strong>{{ $contact->name }}</strong> ({{ $contact->email }})
        @if ($contact->phone) &middot; {{ $contact->phone }} @endif
        <br>{{ $contact->created_at->translatedFormat('d F Y, H:i') }} WIB
    </p>

    <div class="p-3 bg-light rounded-3">
        {{ $contact->message }}
    </div>

    <div class="mt-4">
        <a href="mailto:{{ $contact->email }}" class="btn btn-eco-primary">
            <i class="fa-solid fa-reply"></i> Balas via Email
        </a>
        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="d-inline form-delete-confirm">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger"><i class="fa-solid fa-trash"></i> Hapus Pesan</button>
        </form>
    </div>
</div>
@endsection
