@extends('layouts.app')

@section('title', 'Quiz: ' . $quizCategory->name)

@section('content')
<section class="quiz-play-wrapper">
    <div class="container">
        {{--
            Seluruh interaksi quiz (mulai, jawab soal, navigasi, submit hasil)
            ditangani oleh komponen Livewire di bawah ini TANPA reload halaman.
            Sebelumnya halaman ini bergantung pada public/assets/js/quiz.js yang
            tidak pernah ada di project, sehingga quiz tidak bisa dimainkan sama sekali.
        --}}
        <livewire:quiz-play :quiz-category="$quizCategory" />
    </div>
</section>
@endsection
