@extends('layouts.admin')
@section('title', 'Edit Game')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.games.index') }}">Game</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('content')
<div class="admin-card"
     data-lock-type="game"
     data-lock-id="{{ $game->id }}"
     data-lock-heartbeat="{{ route('admin.locks.heartbeat') }}"
     data-lock-release="{{ route('admin.locks.release') }}">
    <h5 class="fw-700 mb-4">Edit Game</h5>
    @include('admin.partials.edit-lock-banner')
    <form action="{{ route('admin.games.update', $game) }}" method="POST" enctype="multipart/form-data">
        @include('admin.games._form')
    </form>
</div>
@endsection
