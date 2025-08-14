<?php

use App\Http\Controllers\AuthViewController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SurveyController;

// Redirect to login
Route::get('/', function () {
    return redirect()->route('login.form');
});

// Authentication Routes Group
Route::prefix('auth')->group(function () {
    Route::get('/login', [AuthViewController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/register', [AuthViewController::class, 'showRegisterForm'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

// Authenticated Routes Group
Route::middleware('auth')->group(function () {
    Route::get('/welcome', function () {
        return view('welcome');
    })->name('welcome');

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    // Survey Routes
    Route::get('/surveys/create', [SurveyController::class, 'create'])->name('surveys.create');
    Route::get('/surveys', [SurveyController::class, 'index'])->name('surveys.index');
    Route::get('/surveys/published', [SurveyController::class, 'published'])->name('surveys.published');
    Route::post('/surveys/store', [SurveyController::class, 'store'])->name('surveys.store');
    Route::get('/surveys/drafts', [SurveyController::class, 'drafts'])->name('surveys.drafts');
    Route::get('surveys/{id}/edit', [SurveyController::class, 'edit'])->name('surveys.edit');
    Route::put('/surveys/{id}', [SurveyController::class, 'update'])->name('surveys.update');
    Route::delete('/surveys/{id}', [SurveyController::class, 'destroy'])->name('surveys.destroy');
    Route::get('/surveys/{id}', [SurveyController::class, 'show'])->name('surveys.show');

    // Additional Routes
    Route::get('/users/index', [SurveyController::class, 'indexx'])->name('users.index');
    Route::get('/reports/index', [SurveyController::class, 'indexxx'])->name('reports.index');
    Route::get('/list/surveys', [SurveyController::class, 'adminList'])->name('list.surveys.index');
});
