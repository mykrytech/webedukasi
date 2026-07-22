@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Pesan Masuk</li>
@endsection

@section('content')
<div class="admin-card">
    <h5 class="fw-700 mb-3">Pesan dari Pengunjung</h5>

    <div class="table-responsive table-responsive-eco">
        <table class="table table-admin align-middle">
            <thead><tr><th></th><th>Nama</th><th>Email</th><th>Subjek</th><th>Tanggal</th><th class="text-end">kelola</th></tr></thead>
            <tbody>
                @forelse ($contacts as $contact)
                    <tr class="{{ !$contact->is_read ? 'fw-700' : '' }}">
                        <td data-label="Status">
                            @if (!$contact->is_read)
                                <span class="dot-unread" aria-label="Belum dibaca"></span>
                            @endif
                        </td>
                        <td data-label="Nama">{{ $contact->name }}</td>
                        <td data-label="Email">{{ $contact->email }}</td>
                        <td data-label="Subjek">{{ Str::limit($contact->subject, 30) }}</td>
                        <td data-label="Tanggal">{{ $contact->created_at->translatedFormat('d M Y, H:i') }}</td>
                        <td data-label="Kelola" class="text-end">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-sm btn-outline-primary" aria-label="Lihat pesan dari {{ $contact->name }}"><i class="fa-solid fa-eye"></i></a>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="d-inline form-delete-confirm">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus pesan dari {{ $contact->name }}"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-envelope"></i>
                                <h5>Belum ada pesan masuk</h5>
                                <p class="mb-0">Pesan dari pengunjung akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $contacts->links() }}</div>
</div>
@endsection
