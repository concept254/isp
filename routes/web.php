<?php

use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryAdminController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubscriberAdminController;
use App\Http\Controllers\Admin\TicketAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\ArtController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubscribeController;
use Illuminate\Support\Facades\Route;

// ---------------- Public site ----------------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');

Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/specials', [ProductController::class, 'specials'])->name('specials');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/brands', [BrandController::class, 'index'])->name('brands');
Route::get('/brands/{slug}', [BrandController::class, 'show'])->name('brand.show');
Route::get('/track-order', [TrackController::class, 'show'])->name('track');
Route::post('/track-order', [TrackController::class, 'lookup'])->middleware('throttle:15,1')->name('track.lookup');
Route::get('/currency/{code}', [CurrencyController::class, 'set'])->name('currency');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/cart/mini', [CartController::class, 'mini'])->name('cart.mini');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store')->middleware('throttle:10,1');
Route::get('/order/{reference}', [CheckoutController::class, 'complete'])->name('checkout.complete');

Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news/category/{slug}', [NewsController::class, 'category'])->name('news.category');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/gallery', [ContentController::class, 'gallery'])->name('gallery');
Route::get('/faqs', [ContentController::class, 'faqs'])->name('faqs');
Route::get('/support', [ContentController::class, 'support'])->name('support');
Route::get('/contact', [ContentController::class, 'contact'])->name('contact');
Route::post('/contact', [ContentController::class, 'contactSend'])->name('contact.send')->middleware('throttle:10,1');
Route::get('/page/{slug}', [ContentController::class, 'page'])->name('page');

Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/suggest', [SearchController::class, 'suggest'])->name('search.suggest');

Route::post('/subscribe', [SubscribeController::class, 'store'])->name('subscribe')->middleware('throttle:10,1');
Route::get('/unsubscribe/{token}', [SubscribeController::class, 'unsubscribe'])->name('unsubscribe');
Route::post('/inquiry', [InquiryController::class, 'store'])->name('inquiry.store')->middleware('throttle:10,1');

Route::get('/art/{kind}/{seed}.svg', [ArtController::class, 'show'])->where('seed', '[0-9]+')->name('art')
    ->withoutMiddleware([
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \Illuminate\Cookie\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
        \App\Http\Middleware\TrackVisit::class,
    ]);
Route::get('/sitemap.xml', [ContentController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [ContentController::class, 'robots']);

// ---------------- Auth ----------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->name('password.email')->middleware('throttle:6,1');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verify'])->middleware('signed')->name('verification.verify');
Route::post('/email/resend', [AuthController::class, 'resend'])->name('verification.resend')->middleware('throttle:3,1');

// ---------------- Client account ----------------
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
    Route::post('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
    Route::get('/orders/{reference}', [AccountController::class, 'orderShow'])->name('orders.show');
    Route::get('/tickets', [AccountController::class, 'tickets'])->name('tickets');
    Route::get('/tickets/new', [AccountController::class, 'ticketCreate'])->name('tickets.create');
    Route::post('/tickets', [AccountController::class, 'ticketStore'])->name('tickets.store');
    Route::get('/tickets/{reference}', [AccountController::class, 'ticketShow'])->name('tickets.show');
    Route::post('/tickets/{reference}/reply', [AccountController::class, 'ticketReply'])->name('tickets.reply');
});

// ---------------- Super admin ----------------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/live', [DashboardController::class, 'live'])->name('live');
    Route::get('/monitor', [DashboardController::class, 'monitor'])->name('monitor');

    Route::get('/orders', [OrderAdminController::class, 'index'])->name('orders');
    Route::get('/orders/{order}', [OrderAdminController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}', [OrderAdminController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{order}', [OrderAdminController::class, 'destroy'])->name('orders.destroy');

    Route::get('/inquiries', [InquiryAdminController::class, 'index'])->name('inquiries');
    Route::get('/inquiries/{inquiry}', [InquiryAdminController::class, 'show'])->name('inquiries.show');
    Route::post('/inquiries/{inquiry}', [InquiryAdminController::class, 'update'])->name('inquiries.update');
    Route::delete('/inquiries/{inquiry}', [InquiryAdminController::class, 'destroy'])->name('inquiries.destroy');

    Route::get('/tickets', [TicketAdminController::class, 'index'])->name('tickets');
    Route::get('/tickets/{ticket}', [TicketAdminController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [TicketAdminController::class, 'reply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/status', [TicketAdminController::class, 'status'])->name('tickets.status');

    Route::get('/users', [UserAdminController::class, 'index'])->name('users');
    Route::get('/users/create', [UserAdminController::class, 'create'])->name('users.create');
    Route::post('/users', [UserAdminController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserAdminController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserAdminController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/toggle', [UserAdminController::class, 'toggle'])->name('users.toggle');
    Route::delete('/users/{user}', [UserAdminController::class, 'destroy'])->name('users.destroy');

    Route::get('/subscribers', [SubscriberAdminController::class, 'index'])->name('subscribers');
    Route::get('/subscribers/export', [SubscriberAdminController::class, 'export'])->name('subscribers.export');
    Route::post('/subscribers/{subscriber}/toggle', [SubscriberAdminController::class, 'toggle'])->name('subscribers.toggle');
    Route::delete('/subscribers/{subscriber}', [SubscriberAdminController::class, 'destroy'])->name('subscribers.destroy');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/logs', [LogController::class, 'index'])->name('logs');

    Route::post('upload-image', [\App\Http\Controllers\Admin\UploadController::class, 'image'])->name('upload.image');

    // generic CRUD driven by config/admin.php
    Route::get('/r/{resource}', [ResourceController::class, 'index'])->name('resource.index');
    Route::get('/r/{resource}/create', [ResourceController::class, 'create'])->name('resource.create');
    Route::post('/r/{resource}', [ResourceController::class, 'store'])->name('resource.store');
    Route::get('/r/{resource}/{id}/edit', [ResourceController::class, 'edit'])->name('resource.edit');
    Route::put('/r/{resource}/{id}', [ResourceController::class, 'update'])->name('resource.update');
    Route::delete('/r/{resource}/{id}', [ResourceController::class, 'destroy'])->name('resource.destroy');
});
