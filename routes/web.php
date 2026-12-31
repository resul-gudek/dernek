<?php

use App\Http\Controllers\Member\AuthController;
use App\Http\Controllers\Member\DashboardController;
use App\Http\Controllers\Member\PasswordController;
use App\Http\Controllers\Member\PaymentController;
use App\Http\Controllers\PaytrCallbackController;
use App\Http\Controllers\Site\ContentController;
use App\Http\Controllers\Site\FormController;
use App\Http\Controllers\Site\InvitationController;
use App\Http\Controllers\Site\SiteController;
use App\Http\Middleware\CheckSiteMaintenance;
use Illuminate\Support\Facades\Route;

// PayTR sunucudan sunucuya bildirim (CSRF ve bakım modundan muaf)
Route::post('paytr/callback', PaytrCallbackController::class)->name('paytr.callback');

Route::middleware(CheckSiteMaintenance::class)->group(function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::get('sayfa/{page}', [SiteController::class, 'page'])->name('page');
    Route::get('kvkk', [SiteController::class, 'kvkk'])->name('kvkk');
    Route::get('ara', [SiteController::class, 'search'])->middleware('throttle:30,1')->name('search');
    Route::get('mekkeninfethi', [InvitationController::class, 'show'])->name('mekkeninfethi');
    Route::post('mekkeninfethi', [InvitationController::class, 'store'])->middleware('throttle:600,1')->name('mekkeninfethi.store');
    // Umre çekilişi ekranı: yalnızca yönetim paneline girebilen kullanıcılar
    Route::get('mekkeninfethi/cekilis', [InvitationController::class, 'draw'])->middleware('auth')->name('mekkeninfethi.draw');
    Route::get('sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');

    Route::get('gundem', [ContentController::class, 'feed'])->name('feed');
    Route::get('haberler', [ContentController::class, 'posts'])->name('posts.index');
    Route::get('etiket/{tag}', [ContentController::class, 'tag'])->name('posts.tag');
    Route::get('haberler/kategori/{slug}', [ContentController::class, 'legacyCategory']);
    Route::get('haber/{post}', [ContentController::class, 'post'])->name('posts.show');
    Route::get('duyurular', [ContentController::class, 'announcements'])->name('announcements.index');
    Route::get('duyuru/{slug}', [ContentController::class, 'legacyPost']);
    Route::get('etkinlikler', [ContentController::class, 'events'])->name('events.index');
    Route::get('etkinlik/{slug}', [ContentController::class, 'legacyPost']);
    Route::get('galeri', [ContentController::class, 'galleries'])->name('galleries.index');
    Route::get('galeri/{gallery}', [ContentController::class, 'gallery'])->name('galleries.show');
    Route::get('faaliyet-raporlari', [ContentController::class, 'reports'])->name('reports.index');

    Route::get('iletisim', [FormController::class, 'contact'])->name('contact');
    Route::post('iletisim', [FormController::class, 'sendContact'])->middleware('throttle:5,10')->name('contact.send');
    Route::get('gonullu-ol', [FormController::class, 'volunteer'])->name('volunteer');
    Route::post('gonullu-ol', [FormController::class, 'submitVolunteer'])->middleware('throttle:5,10')->name('volunteer.submit');
    Route::get('uyelik-basvurusu', [FormController::class, 'application'])->name('application');
    Route::post('uyelik-basvurusu', [FormController::class, 'submitApplication'])->middleware('throttle:5,10')->name('application.submit');

    // Üye paneli
    Route::prefix('uye')->name('member.')->group(function () {
        Route::middleware('guest:member')->group(function () {
            Route::get('giris', [AuthController::class, 'create'])->name('login');
            Route::post('giris', [AuthController::class, 'store'])->middleware('throttle:10,1');
            Route::get('sifremi-unuttum', [PasswordController::class, 'request'])->name('password.request');
            Route::post('sifremi-unuttum', [PasswordController::class, 'email'])->middleware('throttle:5,10')->name('password.email');
            Route::get('sifre-belirle/{token}', [PasswordController::class, 'reset'])->name('password.reset');
            Route::post('sifre-belirle', [PasswordController::class, 'update'])->middleware('throttle:10,10')->name('password.update');
        });

        Route::middleware('auth:member')->group(function () {
            Route::post('cikis', [AuthController::class, 'destroy'])->name('logout');
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('aidatlarim', [DashboardController::class, 'dues'])->name('dues');
            Route::get('profil', [DashboardController::class, 'profile'])->name('profile');
            Route::put('profil', [DashboardController::class, 'updateProfile'])->name('profile.update');
            Route::put('sifre', [DashboardController::class, 'updatePassword'])->middleware('throttle:10,10')->name('profile.password');
            Route::post('odeme', [PaymentController::class, 'start'])->middleware('throttle:10,1')->name('payment.start');
            Route::get('odeme/{payment}', [PaymentController::class, 'show'])->name('payment.show');
        });

        // PayTR, ödeme sonrası kullanıcıyı buraya yönlendirir (oturum çerezi iframe içinde gelmeyebilir).
        Route::get('odeme-sonuc', [PaymentController::class, 'result'])->name('payment.result');
    });
});
