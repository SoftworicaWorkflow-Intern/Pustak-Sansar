<?php

use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CommerceController as AdminCommerceController;
use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ManuscriptController as AdminManuscriptController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SystemController as AdminSystemController;
use App\Http\Controllers\Admin\TaxonomyController as AdminTaxonomyController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ManuscriptController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TaxonomyController;
use Illuminate\Support\Facades\Route;

// Public Homepage & Locale/Utility
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/locale/{locale}', [HomeController::class, 'switchLocale'])->name('locale.switch');
Route::get('/numerals/{mode}', [HomeController::class, 'switchNumerals'])->name('numerals.switch');
Route::get('/api/search-suggestions', [HomeController::class, 'searchSuggestions'])->name('api.search.suggestions');
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');

// Shop & Catalog
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/books/{book:slug}', [BookController::class, 'show'])->name('books.show');
Route::post('/books/{book:slug}/reviews', [BookController::class, 'storeReview'])->middleware('auth')->name('books.reviews.store');
Route::post('/books/{book:slug}/wishlist', [BookController::class, 'toggleWishlist'])->middleware('auth')->name('wishlist.toggle');

// Taxonomy Pages
Route::get('/authors', [TaxonomyController::class, 'authors'])->name('authors.index');
Route::get('/authors/{author:slug}', [TaxonomyController::class, 'author'])->name('authors.show');
Route::get('/categories/{category:slug}', [TaxonomyController::class, 'category'])->name('categories.show');
Route::get('/series/{series:slug}', [TaxonomyController::class, 'series'])->name('series.show');
Route::get('/publishers/{publisher:slug}', [TaxonomyController::class, 'publisher'])->name('publishers.show');

// Cart & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/items/{itemId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/items/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::get('/checkout/shipping-estimate', [CheckoutController::class, 'shippingEstimate'])->name('checkout.shipping');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:checkout')->name('checkout.store');

// Payment Gateways (Nepal Sandbox + Live-Ready Callbacks)
Route::get('/payments/esewa/{order:order_number}/redirect', [CheckoutController::class, 'esewaRedirect'])->name('payment.esewa.redirect');
Route::get('/payments/esewa/{order:order_number}/sandbox', [CheckoutController::class, 'esewaSandbox'])->name('payment.esewa.sandbox');
Route::match(['get', 'post'], '/payments/esewa/{order:order_number}/callback', [CheckoutController::class, 'esewaCallback'])->name('payment.esewa.callback');
Route::get('/payments/esewa/{order:order_number}/failure', [CheckoutController::class, 'esewaFailure'])->name('payment.esewa.failure');

Route::get('/payments/khalti/{order:order_number}/redirect', [CheckoutController::class, 'khaltiRedirect'])->name('payment.khalti.redirect');
Route::get('/payments/khalti/{order:order_number}/sandbox', [CheckoutController::class, 'khaltiSandbox'])->name('payment.khalti.sandbox');
Route::match(['get', 'post'], '/payments/khalti/{order:order_number}/callback', [CheckoutController::class, 'khaltiCallback'])->name('payment.khalti.callback');

Route::get('/payments/bank/{order:order_number}', [CheckoutController::class, 'bankInstructions'])->name('payment.bank.instructions');
Route::post('/payments/bank/{order:order_number}', [CheckoutController::class, 'bankProofSubmit'])->name('payment.bank.submit');

// Orders & Invoices
Route::get('/orders/track', [CheckoutController::class, 'track'])->name('orders.track');
Route::get('/orders/{order:order_number}/confirmation', [CheckoutController::class, 'confirmation'])->name('orders.confirmation');
Route::get('/orders/{order:order_number}/invoice', [CheckoutController::class, 'invoice'])->name('orders.invoice');

// Manuscripts
Route::get('/submit-manuscript', [ManuscriptController::class, 'create'])->name('manuscripts.create');
Route::post('/submit-manuscript', [ManuscriptController::class, 'store'])->middleware('throttle:forms')->name('manuscripts.store');
Route::get('/track-manuscript', [ManuscriptController::class, 'track'])->name('manuscripts.track');

// Blog & Events
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');
Route::post('/events/{event:slug}/rsvp', [EventController::class, 'rsvp'])->middleware('throttle:forms')->name('events.rsvp');

// Contact, Newsletter & Static Pages
Route::get('/contact', [PageController::class, 'contact'])->name('contact.show');
Route::post('/contact', [PageController::class, 'sendContact'])->middleware('throttle:forms')->name('contact.send');
Route::post('/newsletter/subscribe', [PageController::class, 'subscribe'])->middleware('throttle:forms')->name('newsletter.subscribe');
Route::get('/page/{slug}', [PageController::class, 'show'])->name('pages.show');

// Customer Dashboard & Auth Profile
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');
    Route::post('/customer/addresses', [CustomerDashboardController::class, 'storeAddress'])->name('customer.addresses.store');
    Route::delete('/customer/addresses/{address}', [CustomerDashboardController::class, 'deleteAddress'])->name('customer.addresses.destroy');
    Route::get('/ebooks/download/{orderItem}', [CustomerDashboardController::class, 'downloadEbook'])
        ->middleware('signed')
        ->name('ebooks.download');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Panel (Admin & Editor)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:Admin|Editor'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('books/export-csv', [AdminBookController::class, 'exportCsv'])->name('books.export');
    Route::post('books/import-csv', [AdminBookController::class, 'importCsv'])->name('books.import');
    Route::resource('books', AdminBookController::class)->except(['show']);

    Route::get('authors', [AdminTaxonomyController::class, 'authors'])->name('authors.index');
    Route::post('authors', [AdminTaxonomyController::class, 'storeAuthor'])->name('authors.store');
    Route::delete('authors/{author}', [AdminTaxonomyController::class, 'destroyAuthor'])->name('authors.destroy');

    Route::get('categories', [AdminTaxonomyController::class, 'categories'])->name('categories.index');
    Route::post('categories', [AdminTaxonomyController::class, 'storeCategory'])->name('categories.store');
    Route::delete('categories/{category}', [AdminTaxonomyController::class, 'destroyCategory'])->name('categories.destroy');

    Route::get('series', [AdminTaxonomyController::class, 'series'])->name('series.index');
    Route::post('series', [AdminTaxonomyController::class, 'storeSeries'])->name('series.store');
    Route::post('translators', [AdminTaxonomyController::class, 'storeTranslator'])->name('translators.store');

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/export-csv', [AdminOrderController::class, 'exportCsv'])->name('orders.export');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('orders/{order}/shipping-label', [AdminOrderController::class, 'shippingLabel'])->name('orders.label');

    Route::get('coupons', [AdminCommerceController::class, 'coupons'])->name('coupons.index');
    Route::post('coupons', [AdminCommerceController::class, 'storeCoupon'])->name('coupons.store');
    Route::post('shipping-zones', [AdminCommerceController::class, 'storeShippingZone'])->name('shipping-zones.store');
    Route::get('reviews', [AdminCommerceController::class, 'reviews'])->name('reviews.index');
    Route::patch('reviews/{review}', [AdminCommerceController::class, 'updateReviewStatus'])->name('reviews.update');

    Route::get('manuscripts', [AdminManuscriptController::class, 'index'])->name('manuscripts.index');
    Route::get('manuscripts/{manuscript}', [AdminManuscriptController::class, 'show'])->name('manuscripts.show');
    Route::patch('manuscripts/{manuscript}', [AdminManuscriptController::class, 'update'])->name('manuscripts.update');
    Route::get('manuscripts/{manuscript}/sample', [AdminManuscriptController::class, 'downloadSample'])->name('manuscripts.sample');

    Route::get('blog', [AdminContentController::class, 'blog'])->name('blog.index');
    Route::post('blog', [AdminContentController::class, 'storeBlog'])->name('blog.store');
    Route::delete('blog/{post}', [AdminContentController::class, 'destroyBlog'])->name('blog.destroy');

    Route::get('events', [AdminContentController::class, 'events'])->name('events.index');
    Route::post('events', [AdminContentController::class, 'storeEvent'])->name('events.store');

    Route::get('cms', [AdminContentController::class, 'cms'])->name('cms.index');
    Route::post('cms/pages', [AdminContentController::class, 'storePage'])->name('cms.pages.store');
    Route::post('cms/banners', [AdminContentController::class, 'storeBanner'])->name('cms.banners.store');
    Route::post('cms/testimonials', [AdminContentController::class, 'storeTestimonial'])->name('cms.testimonials.store');

    Route::middleware('role:Admin')->group(function () {
        Route::get('users', [AdminSystemController::class, 'users'])->name('users.index');
        Route::post('users', [AdminSystemController::class, 'storeUser'])->name('users.store');
        Route::patch('users/{user}/role', [AdminSystemController::class, 'updateUserRole'])->name('users.role');
        Route::patch('users/{user}/password', [AdminSystemController::class, 'updateUserPassword'])->name('users.password');
        Route::get('settings', [AdminSystemController::class, 'settings'])->name('settings.index');
        Route::post('settings', [AdminSystemController::class, 'updateSettings'])->name('settings.update');
        Route::patch('settings/password', [AdminSystemController::class, 'updateOwnPassword'])->name('settings.password');
    });
});

require __DIR__.'/auth.php';
