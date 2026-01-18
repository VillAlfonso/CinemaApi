<?php


use App\Http\Controllers\MovieWebController;

Route::get('/movies', [MovieWebController::class, 'index'])->name('movies.index');
Route::get('/movies/create', [MovieWebController::class, 'create'])->name('movies.create');
Route::post('/movies', [MovieWebController::class, 'store'])->name('movies.web.store');
Route::get('/movies/{id}/edit', [MovieWebController::class, 'edit'])->name('movies.edit');
Route::put('/movies/{id}', [MovieWebController::class, 'update'])->name('movies.update');
Route::delete('/movies/{id}', [MovieWebController::class, 'destroy'])->name('movies.destroy');

// Optional extras
Route::get('/movies/trash', [MovieWebController::class, 'trash'])->name('movies.trash');
Route::post('/movies/{id}/restore', [MovieWebController::class, 'restore'])->name('movies.restore');
