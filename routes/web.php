<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

/*
 * Each language ends with its own fallback, so a mistyped address gets a "not found" page in that language.
 * English comes first because Laravel uses the first fallback that matches.
 */
Route::middleware('locale:en')->prefix('en')->name('en.')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('work', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('work/{project}', [ProjectController::class, 'show'])->name('projects.show');

    Route::fallback(fn () => abort(404))->name('not-found');
});

Route::middleware('locale:lv')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('darbi', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('darbi/{project}', [ProjectController::class, 'show'])->name('projects.show');

    Route::fallback(fn () => abort(404))->name('not-found');
});
