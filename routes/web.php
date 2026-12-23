<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PriceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Livewire\Projects;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::middleware(['auth', 'verified'])->prefix('dashboard')->group(function () {
    Route::get('/', Projects\Index::class)->name('dashboard');
    Route::get('projects/create', Projects\Edit::class)->name('dashboard.projects.create');
    Route::get('projects/{project:id}/edit', Projects\Edit::class)->name('dashboard.projects.edit');
});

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

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');

$showAboutPage = function (): View {
    abort_unless(config('site.about_published'), 404);

    return view('site.about');
};

/*
 * Each language ends with its own fallback, so a mistyped address gets a "not found" page in that language.
 * English comes first because Laravel uses the first fallback that matches.
 */
Route::middleware('locale:en')->prefix('en')->name('en.')->group(function () use ($showAboutPage) {
    Route::get('/', HomeController::class)->name('home');
    Route::get('work', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('work/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('shopify-store-development', ServiceController::class)->defaults('service', 'shopify')->name('services.shopify');
    Route::get('booking-system-development', ServiceController::class)->defaults('service', 'booking')->name('services.booking');
    Route::get('website-prices', PriceController::class)->name('prices');
    Route::get('about', $showAboutPage)->name('about');
    Route::view('privacy-policy', 'site.privacy.en')->name('privacy');

    Route::fallback(fn () => abort(404))->name('not-found');
});

Route::middleware('locale:lv')->group(function () use ($showAboutPage) {
    Route::get('/', HomeController::class)->name('home');
    Route::get('darbi', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('darbi/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('shopify-veikalu-izstrade', ServiceController::class)->defaults('service', 'shopify')->name('services.shopify');
    Route::get('rezervaciju-sistemu-izstrade', ServiceController::class)->defaults('service', 'booking')->name('services.booking');
    Route::get('cik-maksa-majaslapas-izveide', PriceController::class)->name('prices');
    Route::get('par-mums', $showAboutPage)->name('about');
    Route::view('privatuma-politika', 'site.privacy.lv')->name('privacy');

    Route::fallback(fn () => abort(404))->name('not-found');
});
