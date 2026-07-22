@extends('layouts.admin')

@section('title', 'Edit Soal')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.questions.index') }}">Soal Quiz</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection


@section('content')
<div class="admin-card"
     data-lock-type="question"
     data-lock-id="{{ $question->id }}"
     data-lock-heartbeat="{{ route('admin.locks.heartbeat') }}"
     data-lock-release="{{ route('admin.locks.release') }}">
    <h5 class="fw-700 mb-4">Edit Soal Quiz</h5>
    @include('admin.partials.edit-lock-banner')

    @if ($quizCategories->isEmpty())
        <div class="alert alert-warning d-flex align-items-start gap-2">
            <i class="fa-solid fa-triangle-exclamation mt-1"></i>
            <div>
                <strong>Belum ada Kategori Quiz yang aktif.</strong>
                <a href="{{ route('admin.quiz-categories.create') }}" class="alert-link">Buat Kategori Quiz sekarang &rarr;</a>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.questions.update', $question) }}" method="POST" enctype="multipart/form-data">
        @include('admin.questions._form')
    </form>
</div>
@endsection
