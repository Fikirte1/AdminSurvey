<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SurveyController;



Route::post('/surveys/{surveyId}/submit', [ResponseController::class, 'submitSurvey']);
Route::get('/surveys/{surveyId}/responses', [ResponseController::class, 'getSurveyResponses']);
Route::get('/surveys', [SurveyController::class, 'index']);
Route::get('/survey/{id}', [SurveyController::class, 'show']);
