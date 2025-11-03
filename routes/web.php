<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Banner;

// Language switching route
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/', function () {
    return view('welcome');
});
Route::get('/shop', [App\Http\Controllers\ShopController::class, 'index'])->name('shop');
Route::get('/contact', function () {
    $contactBanner = Banner::where('is_active', true)->where('position', 'contact')->orderBy('order')->first();
    return view('contact', compact('contactBanner'));
});
Route::post('/contact', [App\Http\Controllers\ContactMessageController::class, 'store'])->name('contact.store');
Route::get('/about', function () {
    $aboutBanner = Banner::where('is_active', true)->where('position', 'about')->orderBy('order')->first();
    return view('about', compact('aboutBanner'));
});
Route::get('/product-details/{id}', [App\Http\Controllers\ShopController::class, 'show'])->name('product.details');
Route::get('/login', function () {
    return view('login');
})->name('login');
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'string'],
        'password' => ['required'],
    ]);

    // Check if user entered username or email
    $field = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'email';
    
    // Allow login with either username (treated as email) or email
    $loginAttempt = [
        'email' => $credentials['email'],
        'password' => $credentials['password']
    ];

    if (Auth::attempt($loginAttempt, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
});

// Dashboard routes - protected by authentication
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/sliders', [App\Http\Controllers\SliderController::class, 'index'])->name('dashboard.sliders');
    Route::get('/dashboard/banners', [App\Http\Controllers\BannerController::class, 'index'])->name('dashboard.banners');
    Route::get('/dashboard/products', [App\Http\Controllers\ProductController::class, 'index'])->name('dashboard.products');
    Route::post('/dashboard/sliders', [App\Http\Controllers\SliderController::class, 'store'])->name('sliders.store');
    Route::put('/dashboard/sliders/{id}', [App\Http\Controllers\SliderController::class, 'update'])->name('sliders.update');
    Route::delete('/dashboard/sliders/{id}', [App\Http\Controllers\SliderController::class, 'destroy'])->name('sliders.destroy');
    Route::post('/dashboard/sliders/update-order', [App\Http\Controllers\SliderController::class, 'updateOrder'])->name('sliders.updateOrder');
    Route::post('/dashboard/banners', [App\Http\Controllers\BannerController::class, 'store'])->name('banners.store');
    Route::put('/dashboard/banners/{id}', [App\Http\Controllers\BannerController::class, 'update'])->name('banners.update');
    Route::delete('/dashboard/banners/{id}', [App\Http\Controllers\BannerController::class, 'destroy'])->name('banners.destroy');
    Route::post('/dashboard/banners/update-order', [App\Http\Controllers\BannerController::class, 'updateOrder'])->name('banners.updateOrder');
    Route::post('/dashboard/products', [App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
    Route::put('/dashboard/products/{id}', [App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
    Route::delete('/dashboard/products/{id}', [App\Http\Controllers\ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/dashboard/products/update-order', [App\Http\Controllers\ProductController::class, 'updateOrder'])->name('products.updateOrder');
    Route::delete('/dashboard/products/images/{id}', [App\Http\Controllers\ProductController::class, 'deleteImage'])->name('products.deleteImage');
    Route::post('/dashboard/products/images/update-order', [App\Http\Controllers\ProductController::class, 'updateImageOrder'])->name('products.updateImageOrder');
    Route::get('/dashboard/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('dashboard.categories');
    Route::post('/dashboard/categories', [App\Http\Controllers\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/dashboard/categories/{id}', [App\Http\Controllers\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/dashboard/categories/{id}', [App\Http\Controllers\CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('/dashboard/categories/update-order', [App\Http\Controllers\CategoryController::class, 'updateOrder'])->name('categories.updateOrder');
    Route::get('/dashboard/messages', [App\Http\Controllers\ContactMessageController::class, 'index'])->name('dashboard.messages');
    Route::post('/dashboard/messages/{id}/mark-read', [App\Http\Controllers\ContactMessageController::class, 'markAsRead'])->name('messages.markRead');
    Route::delete('/dashboard/messages/{id}', [App\Http\Controllers\ContactMessageController::class, 'destroy'])->name('messages.destroy');
    Route::get('/dashboard/partners', [App\Http\Controllers\PartnerController::class, 'index'])->name('dashboard.partners');
    Route::post('/dashboard/partners', [App\Http\Controllers\PartnerController::class, 'store'])->name('partners.store');
    Route::put('/dashboard/partners/{id}', [App\Http\Controllers\PartnerController::class, 'update'])->name('partners.update');
    Route::delete('/dashboard/partners/{id}', [App\Http\Controllers\PartnerController::class, 'destroy'])->name('partners.destroy');
    Route::post('/dashboard/partners/update-order', [App\Http\Controllers\PartnerController::class, 'updateOrder'])->name('partners.updateOrder');
    Route::get('/dashboard/featured-offers', [App\Http\Controllers\FeaturedOfferController::class, 'index'])->name('dashboard.featured-offers');
    Route::post('/dashboard/featured-offers', [App\Http\Controllers\FeaturedOfferController::class, 'store'])->name('featured-offers.store');
    Route::put('/dashboard/featured-offers/{id}', [App\Http\Controllers\FeaturedOfferController::class, 'update'])->name('featured-offers.update');
    Route::delete('/dashboard/featured-offers/{id}', [App\Http\Controllers\FeaturedOfferController::class, 'destroy'])->name('featured-offers.destroy');
    Route::post('/dashboard/featured-offers/update-order', [App\Http\Controllers\FeaturedOfferController::class, 'updateOrder'])->name('featured-offers.updateOrder');
});