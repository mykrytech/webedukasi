@extends('layouts.admin')

@section('title', 'Kelola Artikel')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Artikel</li>
@endsection

@section('content')
<div class="admin-card">
    <div class="mb-3">
        <h5 class="fw-700">Daftar Artikel</h5>
    </div>

    <x-admin-search
        :routeName="'admin.articles.index'"
        :createRoute="'admin.articles.create'"
        placeholder="artikel, judul..."
        buttonLabel="Tambah Artikel" />

    <div class="table-responsive table-responsive-eco">
        <table class="table table-admin align-middle">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Dilihat</th>
                    <th>Status</th>
                    <th class="text-end">Kelola</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr>
                        <td data-label="Gambar">
                            @if ($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}" class="table-thumb" alt="{{ $article->title }}" loading="lazy">
                            @else
                                <div class="table-thumb-placeholder"><i class="fa-solid fa-image"></i></div>
                            @endif
                        </td>
                        <td data-label="Judul">{{ $article->title }}</td>
                        <td data-label="Kategori"><span class="badge-category">{{ \App\Models\Article::categoryLabels()[$article->category] ?? $article->category }}</span></td>
                        <td data-label="Dilihat">{{ $article->views }}</td>
                        <td data-label="Status">
                            @if ($article->is_published)
                                <span class="badge bg-success">Terbit</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td data-label="Kelola" class="text-end">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit {{ $article->title }}">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline form-delete-confirm">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $article->title }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-newspaper"></i>
                                <h5>Belum ada artikel</h5>
                                <p class="mb-0">Klik "Tambah Artikel" untuk membuat artikel pertama.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $articles->links() }}</div>
</div>
@endsection
