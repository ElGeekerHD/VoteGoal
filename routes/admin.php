<?php

use Azuriom\Plugin\VoteGoal\Controllers\Admin\GoalController;
use Illuminate\Support\Facades\Route;

Route::resource('goals', GoalController::class)->except('show');
Route::post('goals/{goal}/reset', [GoalController::class, 'reset'])->name('goals.reset');

// Redirige /admin/votegoal vers /admin/votegoal/goals
Route::redirect('/', 'goals')->name('index');