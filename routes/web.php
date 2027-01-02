<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectImageController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\WorldCategoryController;
use App\Http\Controllers\Admin\WorldImageController;
use App\Http\Controllers\Admin\WorldItemController;
use App\Http\Controllers\CertificatePageController;
use App\Http\Controllers\DocumentFileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectPageController;
use App\Http\Controllers\WorldPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('projects', [ProjectPageController::class, 'index'])->name('projects.index');
Route::get('projects/{slug}', [ProjectPageController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('projects.show');

Route::get('certificates', [CertificatePageController::class, 'index'])->name('certificates.index');

Route::get('world', [WorldPageController::class, 'index'])->name('world.index');
Route::get('world/{slug}', [WorldPageController::class, 'category'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('world.category');
Route::get('world/{slug}/{item}', [WorldPageController::class, 'item'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->whereNumber('item')
    ->name('world.item');

// Dokumen publik: CV dan Riwayat Hidup
Route::middleware('throttle:60,1')->group(function () {
    Route::get('documents/{type}', [DocumentFileController::class, 'show'])
        ->whereIn('type', ['cv', 'riwayat-hidup'])
        ->name('documents.show');

    Route::get('documents/{type}/download', [DocumentFileController::class, 'download'])
        ->whereIn('type', ['cv', 'riwayat-hidup'])
        ->name('documents.download');
});

Route::prefix('admin')->name('admin.')->group(function () {

    // Hanya untuk yang BELUM login
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:5,1') // maksimal 5 percobaan per menit
            ->name('login.submit');
    });

    // Hanya untuk yang SUDAH login
    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::resource('educations', EducationController::class)->except('show');
        Route::resource('experiences', ExperienceController::class)->except('show');
        Route::resource('skills', SkillController::class)->except('show');
        Route::resource('social-links', SocialLinkController::class)->except('show');

        Route::get('documents/{document}/file', [AdminDocumentController::class, 'file'])->name('documents.file');
        Route::resource('documents', AdminDocumentController::class)->except('show');

        Route::resource('projects', ProjectController::class)->except('show');
        Route::resource('projects.images', ProjectImageController::class)->only(['store', 'update', 'destroy']);

        Route::resource('certificates', CertificateController::class)->except('show');

        Route::resource('world-categories', WorldCategoryController::class)->except('show');
        Route::resource('world-items', WorldItemController::class)->except('show');
        Route::resource('world-items.images', WorldImageController::class)->only(['store', 'update', 'destroy']);
    });
});