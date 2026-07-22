@extends('layouts.admin')

@section('title', 'Kategori Quiz')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Kategori Quiz</li>
@endsection

@section('content')
<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-700 mb-0">Daftar Kategori Quiz</h5>
        <a href="{{ route('admin.quiz-categories.create') }}" class="btn btn-eco-primary">
            <i class="fa-solid fa-plus"></i> Tambah Kategori
        </a>
    </div>

    <div class="table-responsive table-responsive-eco">
        <table class="table table-admin align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jumlah Soal</th>
                    <th>Batas Waktu</th>
                    <th>Status</th>
                    <th class="text-end">Kelola</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($quizCategories as $category)
                    <tr>
                        <td data-label="Nama"><i class="{{ $category->icon ?? 'fa-solid fa-shapes' }}" style="color: {{ $category->color ?? '#22C55E' }}"></i> {{ $category->name }}</td>
                        <td data-label="Jumlah Soal">{{ $category->questions_count }} soal</td>
                        <td data-label="Batas Waktu">{{ gmdate('i:s', $category->time_limit) }} menit</td>
                        <td data-label="Status">
                            @if ($category->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td data-label="Kelola" class="text-end">
                            <a href="{{ route('admin.quiz-categories.edit', $category) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit {{ $category->name }}"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.quiz-categories.destroy', $category) }}" method="POST" class="d-inline form-delete-confirm">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $category->name }}"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fa-solid fa-layer-group"></i>
                                <h5>Belum ada kategori quiz</h5>
                                <p class="mb-0">Klik "Tambah Kategori" untuk membuat kategori baru.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $quizCategories->links() }}</div>
</div>
@endsection
