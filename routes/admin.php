<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VideoController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
        Route::get('forgot-password', [PasswordController::class, 'request'])->name('password.request');
        Route::post('forgot-password', [PasswordController::class, 'email'])->name('password.email');
        Route::get('reset-password/{token}', [PasswordController::class, 'reset'])->name('password.reset');
        Route::post('reset-password', [PasswordController::class, 'update'])->name('password.update');
    });

    Route::middleware(['auth', 'role:admin,editor'])->group(function () {
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::post('categories/reorder', [CategoryController::class, 'reorder'])->name('categories.reorder');
        Route::resource('categories', CategoryController::class)->except(['show']);

        Route::post('media/bulk', [MediaController::class, 'bulk'])->name('media.bulk');
        Route::post('media/{media}/restore', [MediaController::class, 'restore'])->name('media.restore');
        Route::delete('media/{media}/force', [MediaController::class, 'forceDestroy'])->name('media.force');
        Route::get('media/{media}/original', [MediaController::class, 'original'])->name('media.original');
        Route::resource('media', MediaController::class)->except(['show'])->parameters(['media' => 'media']);

        Route::resource('videos', VideoController::class)->except(['show'])->parameters(['videos' => 'video']);
        Route::post('hero-slides/reorder', [HeroSlideController::class, 'reorder'])->name('hero-slides.reorder');
        Route::resource('hero-slides', HeroSlideController::class)->except(['show'])->parameters(['hero-slides' => 'heroSlide']);

        Route::get('homepage', [HomepageController::class, 'edit'])->name('homepage.edit');
        Route::put('homepage', [HomepageController::class, 'update'])->name('homepage.update');

        Route::get('about', [AboutController::class, 'edit'])->name('about.edit');
        Route::put('about', [AboutController::class, 'update'])->name('about.update');

        Route::get('enquiries/export', [EnquiryController::class, 'export'])->name('enquiries.export');
        Route::post('enquiries/{enquiry}/notes', [EnquiryController::class, 'note'])->name('enquiries.notes');
        Route::resource('enquiries', EnquiryController::class)->only(['index', 'show', 'update', 'destroy']);

        Route::resource('testimonials', TestimonialController::class)->except(['show']);
        Route::resource('team', TeamMemberController::class)->except(['show'])->parameters(['team' => 'teamMember']);
        Route::resource('services', ServiceController::class)->except(['show']);

        Route::middleware('role:admin')->group(function () {
            Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
            Route::resource('users', UserController::class)->except(['show']);
            Route::get('activity', [ActivityController::class, 'index'])->name('activity.index');
        });
    });
});
