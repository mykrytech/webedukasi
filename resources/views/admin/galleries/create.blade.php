@extends('layouts.admin')
@section('title', 'Tambah Foto Galeri')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.galleries.index') }}">Galeri</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
@endsection

@section('content')
<div class="admin-card">
    <h5 class="fw-700 mb-4">Tambah Foto Galeri</h5>
    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.galleries._form')
    </form>
</div>
@endsection
