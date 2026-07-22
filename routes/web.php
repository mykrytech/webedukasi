<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EditLockController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\QuizCategoryController;
use App\Http\Controllers\Admin\QuizResultController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\VideoController as AdminVideoController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES - Website Edukasi Petualangan Si Eco
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-desa', [HomeController::class, 'about'])->name('about');

// Belajar Sampah
Route::prefix('belajar')->name('belajar.')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('index');
    Route::get('/konsep-3r', [ArticleController::class, 'threeR'])->name('3r');
    Route::get('/cara-memilah', [ArticleController::class, 'howToSort'])->name('cara-memilah');
    Route::get('/{article}', [ArticleController::class, 'show'])->name('show');
});

// Video Edukasi
Route::prefix('video')->name('video.')->group(function () {
    Route::get('/', [VideoController::class, 'index'])->name('index');
    Route::get('/{video}', [VideoController::class, 'show'])->name('show');
});

// Quiz Edukasi
Route::prefix('quiz')->name('quiz.')->group(function () {
    Route::get('/', [QuizController::class, 'index'])->name('index');
    Route::get('/{quizCategory}/main', [QuizController::class, 'start'])->name('start');
    Route::get('/hasil/{quizResult}', [QuizController::class, 'result'])->name('result');
    Route::get('/sertifikat/{quizResult}', [CertificateController::class, 'download'])->name('certificate');
});

// Game Edukasi
Route::prefix('game')->name('game.')->group(function () {
    Route::get('/', [GameController::class, 'index'])->name('index');
    Route::get('/{game}', [GameController::class, 'show'])->name('show');
    Route::post('/{game}/skor', [GameController::class, 'storeScore'])->name('score');
});

// Galeri
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri.index');

// Kontak
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak.index');
Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.store');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Admin Login)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);
});

Route::middleware('auth')->post('/logout', [AuthController::class, 'destroy'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN PANEL ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('articles', AdminArticleController::class)->except(['show']);
    Route::resource('videos', AdminVideoController::class)->except(['show']);
    Route::resource('quiz-categories', QuizCategoryController::class)->except(['show']);
    Route::resource('questions', QuestionController::class)->except(['show']);
    Route::resource('galleries', AdminGalleryController::class)->except(['show']);
    Route::resource('games', AdminGameController::class)->except(['show']);
    Route::resource('banners', AdminBannerController::class)->except(['show']);

    Route::get('quiz-results', [QuizResultController::class, 'index'])->name('quiz-results.index');
    Route::get('quiz-results/{quizResult}', [QuizResultController::class, 'show'])->name('quiz-results.show');
    Route::delete('quiz-results/{quizResult}', [QuizResultController::class, 'destroy'])->name('quiz-results.destroy');

    Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::delete('contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');

    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    // Dipanggil oleh public/assets/js/edit-lock.js dari halaman edit modul manapun,
    // lihat app/Http/Controllers/Concerns/HandlesConcurrentEditing.php.
    Route::post('locks/heartbeat', [EditLockController::class, 'heartbeat'])->name('locks.heartbeat');
    Route::post('locks/release', [EditLockController::class, 'release'])->name('locks.release');
});
