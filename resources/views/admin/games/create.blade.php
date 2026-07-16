@extends('layouts.admin')
@section('title', 'Tambah Game')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.games.index') }}">Game</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
@endsection

@section('content')
<div class="admin-card">
    <h5 class="fw-700 mb-4">Tambah Game Baru</h5>
    <form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.games._form')
    </form>
</div>
@endsection
