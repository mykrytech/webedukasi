@extends('layouts.admin')

@section('title', 'Kelola Video')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Video</li>
@endsection

@section('content')
<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-700 mb-0">Daftar Video Edukasi</h5>
        <a href="{{ route('admin.videos.create') }}" class="btn btn-eco-primary">
            <i class="fa-solid fa-plus"></i> Tambah Video
        </a>
    </div>

    <div class="table-responsive table-responsive-eco">
        <table class="table table-admin align-middle">
            <thead>
                <tr>
                    <th>Thumbnail</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Dilihat</th>
                    <th>Status</th>
                    <th class="text-end">Kelola</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($videos as $video)
                    <tr>
                        <td data-label="Thumbnail">
                            @if ($video->thumbnail)
                                <img src="{{ $video->thumbnail_url }}" class="table-thumb" alt="{{ $video->title }}" loading="lazy">
                            @else
                                <div class="table-thumb-placeholder"><i class="fa-solid fa-video"></i></div>
                            @endif
                        </td>
                        <td data-label="Judul">{{ $video->title }}</td>
                        <td data-label="Kategori"><span class="badge-category">{{ \App\Models\Article::categoryLabels()[$video->category] ?? $video->category }}</span></td>
                        <td data-label="Dilihat">{{ $video->views }}</td>
                        <td data-label="Status">
                            @if ($video->is_published)
                                <span class="badge bg-success">Terbit</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td data-label="Kelola" class="text-end">
                            <a href="{{ route('admin.videos.edit', $video) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit {{ $video->title }}"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" class="d-inline form-delete-confirm">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $video->title }}"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-brands fa-youtube"></i>
                                <h5>Belum ada video</h5>
                                <p class="mb-0">Klik "Tambah Video" untuk menambahkan video edukasi.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $videos->links() }}</div>
</div>
@endsection
