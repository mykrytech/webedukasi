@extends('layouts.admin')

@section('title', 'Edit Video')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.videos.index') }}">Video</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection


@section('content')
<div class="admin-card">
    <h5 class="fw-700 mb-4">Edit Video</h5>
    <form action="{{ route('admin.videos.update', $video) }}" method="POST" enctype="multipart/form-data">
        @include('admin.videos._form')
    </form>
</div>
@endsection
