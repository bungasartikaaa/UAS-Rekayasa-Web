
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TalentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/campaign', [HomeController::class, 'campaign'])
    ->name('campaign');

Route::get('/campaign/{id}', [HomeController::class, 'campaignDetail'])
    ->name('campaign.detail');

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/collection', [HomeController::class, 'collection'])
    ->name('collection');

Route::get('/profile', function () {
    return view('public.profile');
})->name('profile');

Route::get('/contact', function () {
    return view('public.contact');
})->name('contact');

// Admin
Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
})->middleware('auth');

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::get('/login/admin', function () {
    if (Auth::check()) {
        return app(DashboardController::class)->index();
    }

    return app(AuthController::class)->showLogin();
})->name('login.admin');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard dan Campaign
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Export semua campaign ke PDF
    Route::get('/campaigns/export-pdf', [CampaignController::class, 'exportPdf'])
        ->name('campaigns.exportPdf');

    // Export satu campaign ke PDF
    Route::get('/campaigns/{id}/pdf', [CampaignController::class, 'singlePdf'])
        ->name('campaigns.singlePdf');

    // CRUD Campaign
    Route::resource('campaigns', CampaignController::class)
        ->except(['show']);

    Route::resource('talents', TalentController::class);

});
