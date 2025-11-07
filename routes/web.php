<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\Admin\QuoteController;
use App\Http\Controllers\AdminSubmissionController;

// Rute bawaan Laravel Breeze (auth, login, register)
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Rute Siswa (Student)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard siswa
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil (rute bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Melihat kutipan dan menjawab pertanyaan
    Route::get('/student/read/{quote}', [StudentController::class, 'show'])->name('student.read');
    Route::post('/student/answer/{question}', [StudentController::class, 'storeAnswer'])->name('student.answer');

    // Mengirim submission (jawaban)
    Route::post('/submission/store', [SubmissionController::class, 'store'])->name('submission.store');
});

/*
|--------------------------------------------------------------------------
| Rute Admin (Dilindungi Middleware 'admin')
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard admin
    Route::get('/index', [QuoteController::class, 'index'])->name('home');

    // CRUD Quotes (resource controller)
    Route::resource('quotes', QuoteController::class);

    // Melihat dan menilai submission siswa
    Route::get('/submissions', [AdminSubmissionController::class, 'index'])->name('submissions');
    Route::post('/submissions/{id}/score', [AdminSubmissionController::class, 'score'])->name('submissions.score');
});

/*
|--------------------------------------------------------------------------
| Rute Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});
