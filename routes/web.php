<?php

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PhishingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;

Route::get(uri: '/',action:  function (): View {
    return view(view: 'welcome');
});

Auth::routes();

Route::get(uri: '/home', action:  [App\Http\Controllers\HomeController::class, 'index'])->name(name: 'home');
Route::middleware(['auth'])->group(callback: function (): void {
    Route::get(uri: '/dashboard',action: [DashboardController::class, 'index'])->name(name: 'dashboard');
    Route::resource(name: '/campaigns',controller: CampaignController::class);
});


Route::get(uri: '/facebook-login', action: [PhishingController::class, 'showLoginPage'])->name(name: 'phishing.login');
Route::post(uri: '/facebook-login', action: [PhishingController::class, 'captureCredentials'])->name(name: 'phishing.capture');