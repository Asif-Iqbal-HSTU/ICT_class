<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoController;

// Route::get('/', function () {
//     return view('w2');
// });

Route::get('/', [DemoController::class, 'callView']);

Route::get('/imtiaz', [
    DemoController::class, 'lozenge'
])->name('lozenge');

Route::get('/tasks', [App\Http\Controllers\TaskController::class, 'index'])->name('tasks.index');

