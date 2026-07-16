@extends('layouts.admin')

@section('title', 'Edit Kategori Quiz')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.quiz-categories.index') }}">Kategori Quiz</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection


@section('content')
<div class="admin-card">
    <h5 class="fw-700 mb-4">Edit Kategori Quiz</h5>
    <form action="{{ route('admin.quiz-categories.update', $quizCategory) }}" method="POST">
        @include('admin.quiz-categories._form')
    </form>
</div>
@endsection
