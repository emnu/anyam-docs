<?php

use App\Http\Controllers\DocsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DocsController::class, 'overview'])->name('docs.overview');
Route::get('/documentation', [DocsController::class, 'documentation'])->name('docs.documentation');
Route::get('/docs/{category}/{article?}', [DocsController::class, 'article'])->name('docs.article');
Route::get('/architecture', [DocsController::class, 'architecture'])->name('docs.architecture');
Route::get('/setup', [DocsController::class, 'setup'])->name('docs.setup');
Route::get('/reference', [DocsController::class, 'reference'])->name('docs.reference');
Route::get('/training', [DocsController::class, 'training'])->name('docs.training');
Route::get('/training/{module}', [DocsController::class, 'trainingModule'])->name('docs.training.module');

Route::middleware(['anyam.auth', 'anyam.permission:docs.view'])->group(function (): void {
    Route::get('/workspace', [DocsController::class, 'workspace'])->name('docs.workspace');
});
