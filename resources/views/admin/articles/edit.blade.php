@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.articles.index') }}">Artikel</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection


@section('content')
<div class="admin-card"
     data-lock-type="article"
     data-lock-id="{{ $article->id }}"
     data-lock-heartbeat="{{ route('admin.locks.heartbeat') }}"
     data-lock-release="{{ route('admin.locks.release') }}">
    <h5 class="fw-700 mb-4">Edit Artikel</h5>
    @include('admin.partials.edit-lock-banner')
    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @include('admin.articles._form')
    </form>
</div>
@endsection
