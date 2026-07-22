@extends('layouts.admin')

@section('title', 'Edit Kategori Quiz')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.quiz-categories.index') }}">Kategori Quiz</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection


@section('content')
<div class="admin-card"
     data-lock-type="quiz_category"
     data-lock-id="{{ $quizCategory->id }}"
     data-lock-heartbeat="{{ route('admin.locks.heartbeat') }}"
     data-lock-release="{{ route('admin.locks.release') }}">
    <h5 class="fw-700 mb-4">Edit Kategori Quiz</h5>
    @include('admin.partials.edit-lock-banner')
    <form action="{{ route('admin.quiz-categories.update', $quizCategory) }}" method="POST">
        @include('admin.quiz-categories._form')
    </form>
</div>
@endsection
