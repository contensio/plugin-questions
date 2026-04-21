<?php

use Contensio\Questions\Http\Controllers\Frontend\AnswerController;
use Contensio\Questions\Http\Controllers\Frontend\QuestionBoardController;
use Contensio\Questions\Http\Controllers\Frontend\VoteController;
use Contensio\Questions\Support\QuestionsConfig;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    $slug = QuestionsConfig::pageSlug();

    Route::get('/' . $slug,               [QuestionBoardController::class, 'index']) ->name('contensio-questions.public.index');
    Route::get('/' . $slug . '/ask',      [QuestionBoardController::class, 'ask'])   ->name('contensio-questions.public.ask');
    Route::post('/' . $slug,              [QuestionBoardController::class, 'store']) ->name('contensio-questions.public.store');
    Route::get('/' . $slug . '/{slug}',   [QuestionBoardController::class, 'show'])  ->name('contensio-questions.public.show');

    // Answers
    Route::post('/' . $slug . '/{questionId}/answers',                          [AnswerController::class, 'store'])   ->name('contensio-questions.public.answers.store');
    Route::post('/' . $slug . '/{questionId}/answers/{answerId}/accept',        [AnswerController::class, 'accept'])  ->name('contensio-questions.public.answers.accept');
    Route::delete('/' . $slug . '/answers/{answerId}',                          [AnswerController::class, 'destroy']) ->name('contensio-questions.public.answers.destroy');

    // Voting
    Route::post('/' . $slug . '/vote/{type}/{id}', [VoteController::class, 'vote']) ->name('contensio-questions.public.vote');
});
