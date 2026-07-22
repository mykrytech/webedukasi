@extends('layouts.admin')
@section('title', 'Edit Banner')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.banners.index') }}">Banner</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('content')
<div class="admin-card"
     data-lock-type="banner"
     data-lock-id="{{ $banner->id }}"
     data-lock-heartbeat="{{ route('admin.locks.heartbeat') }}"
     data-lock-release="{{ route('admin.locks.release') }}">
    <h5 class="fw-700 mb-4">Edit Banner</h5>
    @include('admin.partials.edit-lock-banner')
    <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
        @include('admin.banners._form')
    </form>
</div>
@endsection
