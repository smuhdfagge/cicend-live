<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\CommunityTrackerController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ResourceController as AdminResourceController;
use App\Http\Controllers\Admin\CommunityImpactController as AdminCommunityImpactController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\Admin\TeamMemberController as AdminTeamMemberController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// About Us
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [AboutController::class, 'contact'])->name('contact');
Route::post('/contact', [AboutController::class, 'sendMessage'])->name('contact.send');

// Programs
Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/programs/{program:slug}', [ProgramController::class, 'show'])->name('programs.show');

// News
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news:slug}', [NewsController::class, 'show'])->name('news.show');

// Resources
Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
Route::get('/resources/{resource:slug}/download', [ResourceController::class, 'download'])->name('resources.download');

// Community Tracker
Route::get('/community-tracker', [CommunityTrackerController::class, 'index'])->name('community-tracker.index');
Route::get('/community-tracker/{impact}', [CommunityTrackerController::class, 'show'])->name('community-tracker.show');

// Donations
Route::get('/donate', [DonationController::class, 'index'])->name('donations.index');
Route::post('/donate', [DonationController::class, 'store'])->name('donations.store');
Route::get('/donate/thank-you/{donation}', [DonationController::class, 'thankYou'])->name('donations.thank-you');

/*
|--------------------------------------------------------------------------
| Member Routes (Authenticated Users)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [MemberController::class, 'profile'])->name('profile');
    Route::put('/profile', [MemberController::class, 'updateProfile'])->name('profile.update');
    Route::get('/documents', [MemberController::class, 'documents'])->name('documents');
    Route::post('/documents', [MemberController::class, 'uploadDocument'])->name('documents.upload');
    Route::get('/password', [MemberController::class, 'changePassword'])->name('password');
    Route::put('/password', [MemberController::class, 'updatePassword'])->name('password.update');
});

// Keep old profile routes for compatibility
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Redirect old dashboard to member dashboard
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('member.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Programs
        Route::resource('programs', AdminProgramController::class);
        
        // News
        Route::resource('news', AdminNewsController::class);
        
        // Resources
        Route::resource('resources', AdminResourceController::class);
        
        // Community Impacts
        Route::resource('impacts', AdminCommunityImpactController::class);
        
        // Members
        Route::get('members', [AdminMemberController::class, 'index'])->name('members.index');
        Route::get('members/{member}', [AdminMemberController::class, 'show'])->name('members.show');
        Route::get('members/{member}/edit', [AdminMemberController::class, 'edit'])->name('members.edit');
        Route::put('members/{member}', [AdminMemberController::class, 'update'])->name('members.update');
        Route::delete('members/{member}', [AdminMemberController::class, 'destroy'])->name('members.destroy');
        Route::post('members/{member}/toggle-status', [AdminMemberController::class, 'toggleStatus'])->name('members.toggle-status');
        
        // Donations
        Route::get('donations', [AdminDonationController::class, 'index'])->name('donations.index');
        Route::get('donations/{donation}', [AdminDonationController::class, 'show'])->name('donations.show');
        Route::put('donations/{donation}/status', [AdminDonationController::class, 'updateStatus'])->name('donations.update-status');
        Route::delete('donations/{donation}', [AdminDonationController::class, 'destroy'])->name('donations.destroy');
        
        // Team Members
        Route::resource('team-members', AdminTeamMemberController::class);
        
        // Settings
        Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [AdminSettingController::class, 'update'])->name('settings.update');
        
        // Contact Messages
        Route::get('messages', [AdminContactMessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [AdminContactMessageController::class, 'show'])->name('messages.show');
        Route::post('messages/{message}/read', [AdminContactMessageController::class, 'markAsRead'])->name('messages.mark-read');
        Route::post('messages/{message}/replied', [AdminContactMessageController::class, 'markAsReplied'])->name('messages.mark-replied');
        Route::delete('messages/{message}', [AdminContactMessageController::class, 'destroy'])->name('messages.destroy');
    });

require __DIR__.'/auth.php';

