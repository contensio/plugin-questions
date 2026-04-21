<?php

use Contensio\Questions\Http\Controllers\Admin\QuestionController;
use Contensio\Questions\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('contensio.route_prefix', 'account'))
    ->middleware(['web', 'contensio.auth', 'contensio.admin'])
    ->name('contensio-questions.')
    ->group(function () {

        Route::prefix('questions')->name('admin.')->group(function () {
            Route::get('/',                       [QuestionController::class, 'index'])         ->name('index');
            Route::get('/{id}',                   [QuestionController::class, 'show'])          ->name('show');
            Route::post('/{id}/close',            [QuestionController::class, 'close'])         ->name('close');
            Route::post('/{id}/reopen',           [QuestionController::class, 'reopen'])        ->name('reopen');
            Route::post('/{id}/pin',              [QuestionController::class, 'pin'])           ->name('pin');
            Route::delete('/{id}',                [QuestionController::class, 'destroy'])       ->name('destroy');
            Route::delete('/answers/{answerId}',  [QuestionController::class, 'destroyAnswer']) ->name('destroy-answer');
        });

        Route::prefix('questions/settings')->name('settings.')->group(function () {
            Route::get('/',  [SettingsController::class, 'index'])  ->name('index');
            Route::post('/', [SettingsController::class, 'update']) ->name('update');
        });
    });
