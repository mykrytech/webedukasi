@extends('layouts.admin')

@section('title', 'Kelola Galeri')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Galeri</li>
@endsection

@section('content')
<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-700 mb-0">Daftar Foto Galeri</h5>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-eco-primary">
            <i class="fa-solid fa-plus"></i> Tambah Foto
        </a>
    </div>

    <div class="row g-3">
        @forelse ($galleries as $gallery)
            <div class="col-6 col-md-3">
                <div class="gallery-admin-card">
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" loading="lazy">
                    <div class="gallery-admin-info">
                        <strong>{{ Str::limit($gallery->title, 20) }}</strong>
                        <span class="badge-category d-block mt-1">{{ \App\Models\Gallery::categoryLabels()[$gallery->category] ?? $gallery->category }}</span>
                        <div class="mt-2">
                            <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit {{ $gallery->title }}"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="d-inline form-delete-confirm">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $gallery->title }}"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <i class="fa-solid fa-images"></i>
                    <h5>Belum ada foto galeri</h5>
                    <p class="mb-0">Klik "Tambah Foto" untuk menambahkan foto kegiatan.</p>
                </div>
            </div>
        @endforelse
    </div>
    <div class="mt-3">{{ $galleries->links() }}</div>
</div>
@endsection
