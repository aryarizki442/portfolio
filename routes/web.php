<?php

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\AchievementController;


Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');

Route::get('/card', function () {
    $pdf = Pdf::loadView('frontend.pages.card');
    return $pdf->download('Arya_Rizki_CV.pdf');
});

// backend
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/dashboard', function () {
    return view('backend.dashboard-content');
})->name('dashboard');


Route::get('/dashboard/contacts', [ContactController::class, 'viewContact'])->name('viewContact');
Route::get('/dashboard/projects', [ProjectController::class, 'viewProject'])->name('viewProject');
Route::get('/dashboard/achievements', [AchievementController::class, 'viewAchievement'])->name('viewAchievement');


Route::get('/test-email', function () {
    try {
        Mail::raw('Test email dari Laravel', function ($message) {
            $message->to('aryarizki442@gmail.com')
                    ->subject('Test Email');
        });
        return 'Email test berhasil dikirim!';
    } catch (\Exception $e) {
        return 'Error: '.$e->getMessage();
    }
});

