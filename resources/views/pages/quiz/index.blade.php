@extends('layouts.admin')

@section('title', 'Hasil Quiz & Leaderboard')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Hasil Quiz</li>
@endsection

@section('content')
<div class="admin-card">
    <div class="mb-3">
        <h5 class="fw-700">Hasil Quiz & Leaderboard</h5>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <form action="{{ route('admin.quiz-results.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama peserta..." value="{{ request('search') }}">
                    <button class="btn btn-eco-primary" type="submit">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
                @if (request('search'))
                    <a href="{{ route('admin.quiz-results.index') }}" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-times"></i>
                    </a>
                @endif
            </form>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.quiz-results.index', ['export' => 'excel']) }}" class="btn btn-outline-success">
                <i class="fa-solid fa-download"></i> Export Excel
            </a>
        </div>
    </div>
</div>

<div class="admin-card mt-3">
    <div class="d-flex align-items-center gap-2 mb-3">
        <h5 class="fw-700 mb-0"><i class="fa-solid fa-trophy text-eco-yellow"></i> Leaderboard — Top 10 Skor Tertinggi</h5>
        @if ($quizCategoryId)
            <span class="badge-category">{{ $quizCategories->firstWhere('id', (int) $quizCategoryId)?->name }}</span>
        @endif
    </div>

    @if ($leaderboard->isEmpty())
        <div class="empty-state">
            <i class="fa-solid fa-trophy"></i>
            <h5>Leaderboard masih kosong</h5>
            <p class="mb-0">Peringkat akan muncul otomatis setelah ada peserta yang menyelesaikan quiz{{ $quizCategoryId ? ' pada kategori ini' : '' }}.</p>
        </div>
    @else
        <div class="table-responsive table-responsive-eco">
            <table class="table table-admin align-middle">
                <thead><tr><th style="width:60px">#</th><th>Peserta</th><th>Kategori</th><th>Skor</th><th>Waktu</th><th>Badge</th></tr></thead>
                <tbody>
                    @foreach ($leaderboard as $i => $result)
                        <tr>
                            <td data-label="Peringkat">
                                @if ($i === 0) <i class="fa-solid fa-medal" style="color:#FACC15"></i>
                                @elseif ($i === 1) <i class="fa-solid fa-medal" style="color:#94a3b8"></i>
                                @elseif ($i === 2) <i class="fa-solid fa-medal" style="color:#CA8A04"></i>
                                @else {{ $i + 1 }}
                                @endif
                            </td>
                            <td data-label="Peserta"><strong>{{ $result->participant_name }}</strong> @if ($result->school_name)<br><small class="text-muted">{{ $result->school_name }}</small>@endif</td>
                            <td data-label="Kategori">{{ $result->quizCategory->name }}</td>
                            <td data-label="Skor"><strong>{{ $result->score }}</strong> / 100</td>
                            <td data-label="Waktu">{{ gmdate('i:s', $result->time_taken ?? 0) }}</td>
                            <td data-label="Badge"><span class="badge bg-primary">{{ $result->badge }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="admin-card mt-3">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="fw-700 mb-0">Hasil Quiz Peserta</h5>
        <form method="GET" class="d-flex gap-2">
            <select name="quiz_category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach ($quizCategories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) $quizCategoryId === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="table-responsive table-responsive-eco">
        <table class="table table-admin align-middle">
            <thead><tr><th>Peserta</th><th>Kategori</th><th>Skor</th><th>Badge</th><th>Tanggal</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($quizResults as $result)
                    <tr>
                        <td data-label="Peserta">{{ $result->participant_name }} @if ($result->school_name)<br><small class="text-muted">{{ $result->school_name }}</small>@endif</td>
                        <td data-label="Kategori">{{ $result->quizCategory->name }}</td>
                        <td data-label="Skor"><strong>{{ $result->score }}</strong> / 100</td>
                        <td data-label="Badge"><span class="badge bg-primary">{{ $result->badge }}</span></td>
                        <td data-label="Tanggal">{{ $result->created_at->translatedFormat('d M Y, H:i') }}</td>
                        <td data-label="Aksi" class="text-end">
                            <a href="{{ route('admin.quiz-results.show', $result) }}" class="btn btn-sm btn-outline-primary" aria-label="Lihat detail hasil"><i class="fa-solid fa-eye"></i></a>
                            <form action="{{ route('admin.quiz-results.destroy', $result) }}" method="POST" class="d-inline form-delete-confirm">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus hasil"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-chart-simple"></i>
                                @if (request('search'))
                                    <h5>Tidak ditemukan</h5>
                                    <p class="mb-0">Tidak ada peserta dengan nama "{{ request('search') }}".</p>
                                @else
                                    <h5>Belum ada hasil quiz</h5>
                                    <p class="mb-0">Hasil akan muncul setelah peserta mengerjakan quiz.</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $quizResults->links() }}</div>
</div>
@endsection
