<?php

use App\Http\Controllers\StudyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/study', [StudyController::class, 'viewer'])->name('viewer');
Route::get('/study/{classSlug}', [StudyController::class, 'viewerClass'])->name('viewer.class');
Route::get('/study/{classSlug}/{subjectSlug}', [StudyController::class, 'viewerSubject'])->name('viewer.subject');
Route::get('/study-material/{slug}', [StudyController::class, 'viewer'])->where('slug', '.*')->name('study.material');

Route::post('/submit-lead', [\App\Http\Controllers\LeadController::class, 'store'])->name('lead.store');


// Admin Auth Routes
Route::get('/admin/login', [\App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('admin.logout');

// Admin Protected Routes
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/structure', [\App\Http\Controllers\AdminController::class, 'structure'])->name('structure');
    Route::get('/settings', [\App\Http\Controllers\AdminController::class, 'settings'])->name('settings');

    // Content Management
    Route::resource('content', \App\Http\Controllers\StudyMaterialController::class)->except(['show'])->names([
        'index'   => 'content.index',
        'create'  => 'content.create',
        'store'   => 'content.store',
        'edit'    => 'content.edit',
        'update'  => 'content.update',
        'destroy' => 'content.destroy',
    ]);

    // Chapter Management
    Route::post('/chapters', [\App\Http\Controllers\ChapterController::class, 'store'])->name('chapters.store');
    Route::put('/chapters/{chapter}', [\App\Http\Controllers\ChapterController::class, 'update'])->name('chapters.update');
    Route::delete('/chapters/{chapter}', [\App\Http\Controllers\ChapterController::class, 'destroy'])->name('chapters.destroy');

    // Topic Management
    Route::post('/topics', [\App\Http\Controllers\TopicController::class, 'store'])->name('topics.store');
    Route::put('/topics/{topic}', [\App\Http\Controllers\TopicController::class, 'update'])->name('topics.update');
    Route::delete('/topics/{topic}', [\App\Http\Controllers\TopicController::class, 'destroy'])->name('topics.destroy');
});
