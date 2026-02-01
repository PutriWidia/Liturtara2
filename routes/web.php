<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TopupController;
use App\Http\Controllers\CasePublicationController;

/*
|--------------------------------------------------------------------------
| HOME & PUBLIC
|--------------------------------------------------------------------------
*/
Route::middleware(['web'])->group(function () {
    Route::get('google/{role}', [AuthController::class, 'RedirectToGoogle'])->name('google.login');
    Route::get('auth/google-callback', [AuthController::class, 'HandleGoogleCallback']);
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/homepage', [HomeController::class, 'index'])->name('homepage');
Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/contact', function () {
    return view('contactus');
})->name('contact');

Route::get('/privacy-policy', function () {
    return view('privacypolicy');
})->name('privacypolicy');

/*
|--------------------------------------------------------------------------
| NEWS (PUBLIC + ADMIN)
|--------------------------------------------------------------------------
*/
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/detail/{id}', [NewsController::class, 'detail'])->name('news.detail');

Route::prefix('admin/news')->group(function () {
    Route::get('/', [NewsController::class, 'show'])->name('news.show');
    Route::get('/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/store', [NewsController::class, 'store'])->name('news.store');
    Route::get('/edit/{id}', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/update/{id}', [NewsController::class, 'update'])->name('news.update');
    Route::delete('/delete/{id}', [NewsController::class, 'destroy'])->name('news.destroy');
});

/*
|--------------------------------------------------------------------------
| CASE OWNER
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\CaseOwner\AuthController as CaseOwnerAuthController;
use App\Http\Controllers\CaseOwner\DashboardController;
use App\Http\Controllers\CaseOwner\ProfileController;
use App\Http\Controllers\CaseOwner\CaseController;
use App\Http\Controllers\CaseOwner\CasesController;
use App\Http\Controllers\CaseOwner\ReviewController;


Route::prefix('caseowner')->name('caseowner.')->group(function () {

    // AUTH
    Route::get('/login', [CaseOwnerAuthController::class, 'login'])->name('login');
    Route::post('/login', [CaseOwnerAuthController::class, 'loginPost'])->name('login.post');
    Route::get('/register', [CaseOwnerAuthController::class, 'register'])->name('register');
    Route::post('/register', [CaseOwnerAuthController::class, 'registerPost'])->name('register.post');

    Route::middleware(['auth', 'verified'])->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

        // PROFILE
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');

        /*
        |--------------------------------------------------------------------------
        |STEP FORM (FORM 1–3)
        |--------------------------------------------------------------------------
        */
        Route::prefix('case')->name('case.')->group(function () {

            // FORM 1
            Route::get('/create/step-1', [CasePublicationController::class, 'form1'])->name('form1');
            Route::post('/create/step-1', [CasePublicationController::class, 'storeForm1'])->name('store.form1');

            // FORM 2
            Route::get('/create/step-2', [CaseController::class, 'form2'])->name('form2');
            Route::post('/create/step-2', [CaseController::class, 'storeForm2'])->name('store.form2');

            // FORM 3
            Route::get('/create/step-3', [CaseController::class, 'form3'])->name('form3');
            Route::post('/create/submit', [CaseController::class, 'submit'])->name('submit');
        });

        /*
        |--------------------------------------------------------------------------
        | CASE LIST PAGE
        |--------------------------------------------------------------------------
        */
        Route::prefix('cases')->name('cases.')->group(function () {
            Route::get('/sent', fn () => view('caseowner.sent'))->name('sent');
            Route::get('/approved', fn () => view('caseowner.approved'))->name('approved');
            Route::get('/inprogress', fn () => view('caseowner.inprogress'))->name('inprogress');
            Route::get('/review', fn () => view('caseowner.review'))->name('review');
            Route::get('/solved', fn () => view('caseowner.solved'))->name('solved');
            Route::get('/rejected', fn () => view('caseowner.rejected'))->name('rejected');
            Route::get('/detail/{id}', fn ($id) => view('caseowner.detail', compact('id')))->name('detail');
        });

        // REVIEW SOLUSI
        Route::get('/cases/{case}/review', [ReviewController::class, 'create'])->name('reviews.create');
        Route::post('/cases/{case}/review', [ReviewController::class, 'store'])->name('reviews.store');
    });
});

/*
|--------------------------------------------------------------------------
| TALENT
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Talent\AuthController as TalentAuthController;
use App\Http\Controllers\Talent\DashboardController as TalentDashboardController;
use App\Http\Controllers\Talent\CasesController as TalentCasesController;

Route::prefix('talent')->name('talent.')->group(function () {

    Route::get('/login', [TalentAuthController::class, 'login'])->name('login');
    Route::post('/login', [TalentAuthController::class, 'loginPost'])->name('login.post');
    Route::get('/register', [TalentAuthController::class, 'register'])->name('register');
    Route::post('/register', [TalentAuthController::class, 'registerPost'])->name('register.post');

    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/dashboard', [TalentDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/cases', [TalentCasesController::class, 'listAvailableCases'])->name('cases');
        Route::post('/cases/{caseId}/proposal', [TalentCasesController::class, 'submitProposal'])->name('submitProposal');
    });
});

/*
|--------------------------------------------------------------------------
| REVIEWER
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Reviewer\AuthController as ReviewerAuthController;
use App\Http\Controllers\Reviewer\DashboardController as ReviewerDashboardController;

Route::prefix('reviewer')->name('reviewer.')->group(function () {
    Route::get('/login', [ReviewerAuthController::class, 'login'])->name('login');
    Route::post('/login', [ReviewerAuthController::class, 'loginPost'])->name('login.post');

    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/dashboard', [ReviewerDashboardController::class, 'index'])->name('dashboard');
    });
});

/*
|--------------------------------------------------------------------------
| AUTH GLOBAL
|--------------------------------------------------------------------------
*/
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

/*
|--------------------------------------------------------------------------
| EMAIL VERIFICATION & PASSWORD
|--------------------------------------------------------------------------
*/
Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'VerifyEmail'])
    ->middleware(['signed'])->name('verification.verify');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [AuthController::class, 'VerifyNotice'])->name('verification.notice');
    Route::post('/email/verification-notification', [AuthController::class, 'VerifyHandler'])
        ->middleware(['throttle:6,1'])->name('verification.send');
});

Route::middleware('guest')->group(function () {
    Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'PasswordEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'PasswordReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'PasswordUpdate'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| TOPUP
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/topup', [TopupController::class, 'showForm'])->name('token.topup.form');
    Route::post('/topup', [TopupController::class, 'checkout'])->name('token.topup.checkout');
    Route::get('/payment-success', [TopupController::class, 'success'])->name('token.topup.success');
});
