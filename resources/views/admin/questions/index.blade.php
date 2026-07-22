@extends('layouts.admin')

@section('title', 'Kelola Soal Quiz')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Soal Quiz</li>
@endsection

@section('content')
<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-700 mb-0">Daftar Soal</h5>
        <a href="{{ route('admin.questions.create') }}" class="btn btn-eco-primary">
            <i class="fa-solid fa-plus"></i> Tambah Soal
        </a>
    </div>

    <div class="table-responsive table-responsive-eco">
        <table class="table table-admin align-middle">
            <thead>
                <tr>
                    <th>Pertanyaan</th>
                    <th>Kategori</th>
                    <th>Tingkat Kesulitan</th>
                    <th class="text-end">Kelola</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($questions as $question)
                    <tr>
                        <td data-label="Pertanyaan">{{ Str::limit($question->question, 60) }}</td>
                        <td data-label="Kategori">{{ $question->quizCategory->name }}</td>
                        <td data-label="Tingkat Kesulitan">
                            <span class="badge bg-{{ $question->difficulty === 'mudah' ? 'success' : ($question->difficulty === 'sedang' ? 'warning' : 'danger') }}">
                                {{ ucfirst($question->difficulty) }}
                            </span>
                        </td>
                        <td data-label="Kelola" class="text-end">
                            <a href="{{ route('admin.questions.edit', $question) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit soal"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" class="d-inline form-delete-confirm">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus soal"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <i class="fa-solid fa-circle-question"></i>
                                <h5>Belum ada soal</h5>
                                <p class="mb-0">Klik "Tambah Soal" untuk membuat soal quiz baru.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $questions->links() }}</div>
</div>
@endsection
