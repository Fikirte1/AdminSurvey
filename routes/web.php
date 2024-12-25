<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SurveyController;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

require __DIR__.'/auth.php';
Route::get('/welcome',function(){
    return view('welcome');
});

Route::get('/dashboard',function(){
    return view('dashboard');
});

Route::get('/surveys/create', [SurveyController::class, 'create'])->name('surveys.create');
Route::get('/surveys', [SurveyController::class, 'index'])->name('surveys.index');
Route::get('/surveys/published', [SurveyController::class, 'published'])->name('surveys.published');
// Route::get('/surveys/draft', [SurveyController::class, 'draft'])->name('surveys.draft');
Route::post('/surveys/store', [SurveyController::class, 'store'])->name('surveys.store');
Route::get('/surveys/drafts', [SurveyController::class, 'drafts'])->name('surveys.drafts');

// Edit Survey Route
// Route::get('/surveys/{id}/edit', [SurveyController::class, 'edit'])->name('surveys.edit');
Route::get('surveys/{id}/edit', [SurveyController::class, 'edit'])->name('surveys.edit');

// Update Survey Route
Route::put('/surveys/{id}', [SurveyController::class, 'update'])->name('surveys.update');

// Delete Survey Route
Route::delete('/surveys/{id}', [SurveyController::class, 'destroy'])->name('surveys.destroy');

// Published Surveys
// Route::get('/published', [SurveyController::class, 'published'])->name('surveys.published');

// Draft Surveys
// Route::get('/drafts', [SurveyController::class, 'draft'])->name('surveys.drafts');


Route::get('/surveys/{id}', [SurveyController::class, 'show'])->name('surveys.show');

Route::get('/users/index', [SurveyController::class, 'indexx'])->name('users.index');
Route::get('/reports/index', [SurveyController::class, 'indexxx'])->name('reports.index');
Route::get('/list/surveys', [SurveyController::class, 'adminList'])->name('list.surveys.index');
