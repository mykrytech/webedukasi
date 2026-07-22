@extends('layouts.admin')

@section('title', 'Tambah Soal')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.questions.index') }}">Soal Quiz</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
@endsection


@section('content')
<div class="admin-card">
    <h5 class="fw-700 mb-4">Tambah Soal Quiz</h5>

    @if ($quizCategories->isEmpty())
        <div class="alert alert-warning d-flex align-items-start gap-2">
            <i class="fa-solid fa-triangle-exclamation mt-1"></i>
            <div>
                <strong>Belum ada Kategori Quiz yang aktif.</strong>
                Soal harus dimasukkan ke dalam sebuah kategori, jadi buat/aktifkan kategori dulu sebelum menambah soal.
                <a href="{{ route('admin.quiz-categories.create') }}" class="alert-link">Buat Kategori Quiz sekarang &rarr;</a>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.questions.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.questions._form')
    </form>
</div>
@endsection
