@extends('layouts.admin')
@section('title', 'Tambah Banner')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.banners.index') }}">Banner</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
@endsection

@section('content')
<div class="admin-card">
    <h5 class="fw-700 mb-4">Tambah Banner Baru</h5>
    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.banners._form')
    </form>
</div>
@endsection
