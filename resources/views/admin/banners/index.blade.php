@extends('layouts.admin')

@section('title', 'Kelola Banner')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Banner</li>
@endsection

@section('content')
<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-700 mb-0">Daftar Banner</h5>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-eco-primary">
            <i class="fa-solid fa-plus"></i> Tambah Banner
        </a>
    </div>

    <div class="table-responsive table-responsive-eco">
        <table class="table table-admin align-middle">
            <thead><tr><th>Gambar</th><th>Judul</th><th>Posisi</th><th>Urutan</th><th>Status</th><th class="text-end">Kelola</th></tr></thead>
            <tbody>
                @forelse ($banners as $banner)
                    <tr>
                        <td data-label="Gambar"><img src="{{ asset('storage/' . $banner->image) }}" class="table-thumb" alt="{{ $banner->title }}" loading="lazy"></td>
                        <td data-label="Judul">{{ $banner->title }}</td>
                        <td data-label="Posisi"><span class="badge-category">{{ ucfirst($banner->position) }}</span></td>
                        <td data-label="Urutan">{{ $banner->order }}</td>
                        <td data-label="Status">
                            @if ($banner->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td data-label="Kelola" class="text-end">
                            <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit {{ $banner->title }}"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline form-delete-confirm">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $banner->title }}"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-panorama"></i>
                                <h5>Belum ada banner</h5>
                                <p class="mb-0">Klik "Tambah Banner" untuk menambahkan banner beranda.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $banners->links() }}</div>
</div>
@endsection
