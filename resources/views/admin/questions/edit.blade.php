@extends('layouts.admin')

@section('title', 'Edit Soal')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.questions.index') }}">Soal Quiz</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection


@section('content')
<div class="admin-card">
    <h5 class="fw-700 mb-4">Edit Soal Quiz</h5>
    <form action="{{ route('admin.questions.update', $question) }}" method="POST" enctype="multipart/form-data">
        @include('admin.questions._form')
    </form>
</div>
@endsection
