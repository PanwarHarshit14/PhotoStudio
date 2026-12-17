<?php

// Admin Controllers
use App\Http\Controllers\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\HeroController as AdminHeroController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
// Web Controllers
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\HomeController;
// Middleware & Other Services
use App\Http\Middleware\AdminMiddleware;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Spatie\Honeypot\ProtectAgainstSpam;
// Admin Routes
Route::group(['prefix' => 'admin-panel', 'as' => 'admin.'], function () {
    // Admin Auth Routes
    Route::get('/login', [AdminAuthController::class, 'showlogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'doLogin'])->name('login.post');
    Route::get('/forgot-password', [AdminAuthController::class, 'showForgotPasswordForm'])->name('forgot-password');
    Route::post('/forgot-password', [AdminAuthController::class, 'sendOtp'])->name('forgot-password.post');
    Route::get('/otp-verification', [AdminAuthController::class, 'showOtpVerificationForm'])->name('otp-verification');
    Route::post('/otp-verification', [AdminAuthController::class, 'verifyOtp'])->name('otp-verification.post');
    Route::get('/reset-password', [AdminAuthController::class, 'showResetPasswordForm'])->name('reset-password');
    Route::post('/reset-password', [AdminAuthController::class, 'resetPassword'])->name('reset-password.post');
    // Protected Admin Routes
    Route::group(['middleware' => AdminMiddleware::class], function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [AdminAuthController::class, 'changeProfile'])->name('profile');
        Route::post('/profile', [AdminAuthController::class, 'changeProfileSave'])->name('profile.post');
        Route::get('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        // Admin Delete Routes
        Route::post('/enquiry/bulk-delete', [AdminEnquiryController::class, 'bulkDelete'])->name('enquiry.bulk-delete');
        Route::post('/gallery/bulk-delete', [AdminGalleryController::class, 'bulkDelete'])->name('gallery.bulk-delete');
        Route::post('/service/bulk-delete', [AdminServiceController::class, 'bulkDelete'])->name('service.bulk-delete');
        Route::post('/hero/bulk-delete', [AdminHeroController::class, 'bulkDelete'])->name('hero.bulk-delete');
        // Admin Pages Routes
        Route::resources([
            'contact' => AdminContactController::class,
            'enquiry' => AdminEnquiryController::class,
            'hero' => AdminHeroController::class,
            'about' => AdminAboutController::class,
            'gallery' => AdminGalleryController::class,
            'service' => AdminServiceController::class,
        ]);
    });
});
// Web Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'sendmail'])->name('contact.mail')->middleware(ProtectAgainstSpam::class);
// Separate 404 Fallbacks for Admin Console vs Public Website
Route::fallback(function (Request $request) {
    if ($request->is('api/*') || $request->expectsJson()) {
        return response()->json(['message' => 'Not Found.'], 404);
    }
    if ($request->is('admin-panel', 'admin-panel/*')) {
        return response()->view('errors.admin.404', [], 404);
    }
    $contact = Schema::hasTable('contacts') ? Contact::first() : null;
    return response()->view('errors.web.404', compact('contact'), 404);
});
