@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.articles.index') }}">Artikel</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection


@section('content')
<div class="admin-card">
    <h5 class="fw-700 mb-4">Edit Artikel</h5>
    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @include('admin.articles._form')
    </form>
</div>
@endsection
