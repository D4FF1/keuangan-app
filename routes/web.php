<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SimulasiController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\TipsController;
use App\Http\Controllers\TargetController;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Auth routes (login/register)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Landing page (guest access)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('welcome'); // halaman landing sebelum login
    })->name('home');
});

/*
|--------------------------------------------------------------------------
| All routes that require authentication
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard / home setelah login
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // Profil user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Simulasi
    Route::get('/simulasi', [SimulasiController::class, 'index'])->name('simulasi');
    Route::post('/api/simulasi', [SimulasiController::class, 'store'])->name('api.simulasi.store');
    Route::get('/api/simulasi/history', [SimulasiController::class, 'history'])->name('api.simulasi.history');

    // Quiz kebutuhan / keinginan
    Route::get('/kebutuhan-keinginan', [QuizController::class, 'index'])->name('kebutuhan-keinginan');
    Route::post('/api/quiz', [QuizController::class, 'store'])->name('api.quiz.store');
    Route::get('/api/quiz/stats', [QuizController::class, 'stats'])->name('api.quiz.stats');
    Route::get('/quiz', function () {
        return view('pages.quiz');
    })->name('quiz');

    // Tips
    Route::get('/tips', [TipsController::class, 'index'])->name('tips');
    Route::post('/api/tips/toggle', [TipsController::class, 'toggle'])->name('api.tips.toggle');
    Route::post('/api/tips/{tipNumber}/note', [TipsController::class, 'addNote'])->name('api.tips.note');
    Route::get('/api/tips/stats', [TipsController::class, 'stats'])->name('api.tips.stats');

    // Target tabungan
    Route::get('/target', [TargetController::class, 'index'])->name('target');
    Route::post('/api/target', [TargetController::class, 'store'])->name('api.target.store');
    Route::post('/api/target/{id}/complete', [TargetController::class, 'complete'])->name('api.target.complete');
    Route::delete('/api/target/{id}', [TargetController::class, 'destroy'])->name('api.target.destroy');
    Route::get('/target-keuangan', function () {
        return view('target.index');
    })->name('target.keuangan');

    // Halaman statis / marketing / fitur tambahan
    Route::get('/budget', [PageController::class, 'budget'])->name('budget');
    Route::get('/tracker', [PageController::class, 'tracker'])->name('tracker');
    Route::post('/subscribe', [PageController::class, 'subscribe'])->name('subscribe');
    Route::get('/komunitas', function () {
        return view('community.index');
    })->name('community');
    Route::get('/challenge', function () {
        return view('pages.challenge');
    })->name('challenge');

});
