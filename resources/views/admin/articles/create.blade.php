@extends('layouts.admin')

@section('title', 'Tambah Artikel')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.articles.index') }}">Artikel</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
@endsection


@section('content')
<div class="admin-card">
    <h5 class="fw-700 mb-4">Tambah Artikel Baru</h5>
    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.articles._form')
    </form>
</div>
@endsection
