<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DataEkstraksi\DataEkstraksiController;
use App\Http\Controllers\Ner\NerController;
use App\Http\Controllers\Pasien\PasienController;
use App\Http\Controllers\Speech\SpeechToTextController;
use App\Http\Middleware\AuthMiddleware;
use App\Models\Pasien;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::prefix('/')->group(function () {
    // Auth
    Route::get('login', [AuthController::class, 'viewLogin'])->name('admin.login');
    Route::post('login', [AuthController::class, 'login'])->name('admin.login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware([AuthMiddleware::class])->group(function () {
        Route::get('dashboard', function () {
            $pasiens = Pasien::query()
                ->orderBy('nama')
                ->get();

            return view('pages.dashboard.index', compact('pasiens'));
        })->name('admin.dashboard');

        Route::post('speech-to-text', [SpeechToTextController::class, 'transcribe'])
            ->name('speech.transcribe');

        Route::post('ner/predict', [NerController::class, 'predict'])
            ->name('ner.predict');

        Route::get('data-ekstraksi', [DataEkstraksiController::class, 'index'])
            ->name('data-ekstraksi.index');
        Route::get('data-ekstraksi/{dataEkstraksi}', [DataEkstraksiController::class, 'show'])
            ->name('data-ekstraksi.show');
        Route::post('data-ekstraksi', [DataEkstraksiController::class, 'store'])
            ->name('data-ekstraksi.store');
        Route::post('data-ekstraksi/{dataEkstraksi}/diagnosis', [DataEkstraksiController::class, 'diagnose'])
            ->name('data-ekstraksi.diagnose');

        Route::get('pasien', [PasienController::class, 'index'])
            ->name('pasien.index');
        Route::get('pasien/create', [PasienController::class, 'create'])
            ->name('pasien.create');
        Route::post('pasien', [PasienController::class, 'store'])
            ->name('pasien.store');
        Route::get('pasien/{pasien}/edit', [PasienController::class, 'edit'])
            ->name('pasien.edit');
        Route::get('pasien/{pasien}/history', [PasienController::class, 'history'])
            ->name('pasien.history');
        Route::put('pasien/{pasien}', [PasienController::class, 'update'])
            ->name('pasien.update');
        Route::delete('pasien/{pasien}', [PasienController::class, 'destroy'])
            ->name('pasien.destroy');
    });

});
