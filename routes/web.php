<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileShareController;
use App\Http\Controllers\DownloadController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/', function () {
        return redirect()->route('file-shares.index');
    });

    Route::resource('file-shares', FileShareController::class);

    Route::get('/password', function () {
        return view('password.edit');
    })->middleware('auth')->name('password.edit');

    Route::delete(
        '/file-shares/{fileShare}',
        [FileShareController::class, 'destroy']
    )->name('file-shares.destroy');

    Route::get(
        '/file-shares/{fileShare}/edit',
        [FileShareController::class, 'edit']
    )->name('file-shares.edit');

    Route::put(
        '/file-shares/{fileShare}',
        [FileShareController::class, 'update']
    )->name('file-shares.update');
});

Route::get(
    '/download/{uuid}',
    [DownloadController::class, 'show']
)->name('download.show');

Route::get(
    '/download/{uuid}/zip',
    [DownloadController::class, 'downloadZip']
)->name('download.zip');

Route::post(
    '/download/{uuid}/password',
    [DownloadController::class, 'password']
)->name('download.password');

require __DIR__ . '/auth.php';
