@extends('layouts.admin')

@section('title', 'Edit Video')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.videos.index') }}">Video</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection


@section('content')
<div class="admin-card"
     data-lock-type="video"
     data-lock-id="{{ $video->id }}"
     data-lock-heartbeat="{{ route('admin.locks.heartbeat') }}"
     data-lock-release="{{ route('admin.locks.release') }}">
    <h5 class="fw-700 mb-4">Edit Video</h5>
    @include('admin.partials.edit-lock-banner')
    <form action="{{ route('admin.videos.update', $video) }}" method="POST" enctype="multipart/form-data">
        @include('admin.videos._form')
    </form>
</div>
@endsection
