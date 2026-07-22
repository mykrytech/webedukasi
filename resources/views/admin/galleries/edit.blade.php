@extends('layouts.admin')
@section('title', 'Edit Foto Galeri')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.galleries.index') }}">Galeri</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('content')
<div class="admin-card"
     data-lock-type="gallery"
     data-lock-id="{{ $gallery->id }}"
     data-lock-heartbeat="{{ route('admin.locks.heartbeat') }}"
     data-lock-release="{{ route('admin.locks.release') }}">
    <h5 class="fw-700 mb-4">Edit Foto Galeri</h5>
    @include('admin.partials.edit-lock-banner')
    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
        @include('admin.galleries._form')
    </form>
</div>
@endsection
