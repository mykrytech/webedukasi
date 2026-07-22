@extends('layouts.admin')

@section('title', 'Kelola Game')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Game</li>
@endsection

@section('content')
<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-700 mb-0">Daftar Game Edukasi</h5>
        <a href="{{ route('admin.games.create') }}" class="btn btn-eco-primary">
            <i class="fa-solid fa-plus"></i> Tambah Game
        </a>
    </div>

    <div class="table-responsive table-responsive-eco">
        <table class="table table-admin align-middle">
            <thead>
                <tr><th>Thumbnail</th><th>Nama</th><th>Tipe</th><th>Total Main</th><th>Status</th><th class="text-end">Kelola</th></tr>
            </thead>
            <tbody>
                @forelse ($games as $game)
                    <tr>
                        <td data-label="Thumbnail">
                            @if ($game->thumbnail)
                                <img src="{{ asset('storage/' . $game->thumbnail) }}" class="table-thumb" alt="{{ $game->name }}" loading="lazy">
                            @else
                                <div class="table-thumb-placeholder"><i class="fa-solid fa-gamepad"></i></div>
                            @endif
                        </td>
                        <td data-label="Nama">{{ $game->name }}</td>
                        <td data-label="Tipe">
                            @php
                                $typeLabels = ['drag_drop' => 'Drag & Drop', 'puzzle' => 'Puzzle', 'tebak_tempat_sampah' => 'Tebak Tempat Sampah'];
                            @endphp
                            <span class="badge-category">{{ $typeLabels[$game->type] ?? $game->type }}</span>
                        </td>
                        <td data-label="Total Main">{{ $game->scores_count }}</td>
                        <td data-label="Status">
                            @if ($game->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td data-label="Kelola" class="text-end">
                            <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit {{ $game->name }}"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.games.destroy', $game) }}" method="POST" class="d-inline form-delete-confirm">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $game->name }}"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-gamepad"></i>
                                <h5>Belum ada game</h5>
                                <p class="mb-0">Klik "Tambah Game" untuk membuat game edukasi baru.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $games->links() }}</div>
</div>
@endsection
