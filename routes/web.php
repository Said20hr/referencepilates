<?php

use App\Http\Controllers\Auth\completeProfileController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Client\BillingController;
use App\Http\Controllers\Client\BlogController;
use App\Http\Controllers\Client\Calendar;
use App\Http\Controllers\Client\ContactController;
use App\Http\Controllers\Client\CourseController;
use App\Http\Controllers\Client\HistoriqueController;
use App\Http\Controllers\Client\ProgressController;
use App\Http\Controllers\Client\Subscription;
use App\Http\Controllers\Public\CoursesController;
use App\Http\Controllers\Public\HomePageController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Stripe Webhook — MUST be before every middleware group.
|
| Stripe sends raw POST requests with no session, no CSRF token, and no
| auth cookie. Placing this route outside all middleware groups avoids:
|   • 419 CSRF token mismatch  ← most common reason webhooks silently fail
|   • 401 / 403 from auth middleware
|   • Session / cookie errors
|
| CSRF exclusion is also required in App\Http\Middleware\VerifyCsrfToken:
|   protected $except = ['stripe/webhook'];
|--------------------------------------------------------------------------
*/
Route::post(
    'stripe/webhook',
    [StripeWebhookController::class, 'handleWebhook']
)->name('cashier.webhook');

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomePageController::class, 'index'])->name('home');
Route::middleware(['auth'])->prefix('site-content')->name('site-content.')->group(function () {
    Route::post('/', [\App\Http\Controllers\SiteContentController::class, 'save'])->middleware('throttle:60,1')->name('save');
    Route::post('/image', [\App\Http\Controllers\SiteContentController::class, 'upload'])->middleware('throttle:30,1')->name('upload');
});
Route::get('/contactez-nous', [HomePageController::class, 'contact'])->name('contact');
Route::get('/qui-sommes-nous', [HomePageController::class, 'AboutUs'])->name('who-we-are');
Route::get('videos', [CoursesController::class, 'index'])->name('videos');
Route::view('/terms',   'client/terms')->name('terms');
Route::view('/privacy', 'client/privacy')->name('privacy');
Route::view('/policy', 'client/legal')->name('policy');
// Not named terms.show / policy.show: Jetstream has routes with those names, which stopped `route:cache`.
Route::redirect('/cgv', '/terms')->name('cgv');
Route::redirect('/mentions-legales', '/policy')->name('mentions-legales');
Route::get('auth/{provider}', [SocialiteController::class, 'redirectTo'])->name('social.redirect');
Route::get('login/{provider}/callback', [SocialiteController::class, 'handleCallback'])
    ->whereIn('provider', ['google', 'facebook'])->name('social.callback');

/*
|--------------------------------------------------------------------------
| Authenticated routes — no subscription check yet
| (checkout, profile completion, thank-you page live here)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', config('jetstream.auth_session')])->group(function () {

    Route::get('/remerciement', [CheckoutController::class, 'thankYou'])->name('thank.you');

    Route::resource('checkout', CheckoutController::class)->only(['index', 'store']);
    Route::post('coupon', [CheckoutController::class, 'validateCoupon'])->name('coupon.validate');

    Route::resource('complete', completeProfileController::class);
});

/*
|--------------------------------------------------------------------------
| Client dashboard — full middleware stack
|
| Middleware applied in order:
|   auth:sanctum       → must be logged in
|   auth_session       → Jetstream session guard
|   completeProfile    → profile must be filled in
|   checkout           → must have an active subscription (or VIP/admin bypass)
|--------------------------------------------------------------------------
*/
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'completeProfile',
])
    ->prefix('mon-espace')
    ->name('dashboard.')
    ->group(function () {

        // ── Home ──────────────────────────────────────────────────────────
        Route::get('/', [CourseController::class, 'index'])
            ->middleware('paused')
            ->name('dashboard');

        // ── Subscription management ───────────────────────────────────────
        Route::delete('/cancel/{plan}',        [Subscription::class, 'cancel'])->name('cancel');
        Route::put('/resume/{plan}',           [Subscription::class, 'resume'])->name('resume');

        // ── Support assistant: instant answers before reaching the coaches ──
        Route::post('/assistant', [ContactController::class, 'ask'])
            ->middleware('throttle:30,1')
            ->name('assistant');

        // ── Light / dark theme, remembered per member ─────────────────────
        Route::post('/theme', function (Request $request) {
            $data = $request->validate(['theme' => ['required', 'in:light,dark']]);
            $request->user()->setThemePreference($data['theme']);

            return response()->json(['theme' => $data['theme']]);
        })->middleware('throttle:30,1')->name('theme');

        // ── Welcome pop-up: remember that the member has seen it ──────────
        Route::post('/bienvenue/vu', function (Request $request) {
            $request->user()->forceFill(['welcome_seen_at' => now()])->save();

            return response()->json(['ok' => true]);
        })->middleware('throttle:30,1')->name('welcome.seen');

        // ── Billing (card update, invoice history) ────────────────────────
        Route::resource('billing', BillingController::class)->only(['index', 'update']);

        Route::get('/billing/invoice/{invoice}', function (Request $request, $invoiceId) {
            return $request->user()->downloadInvoice($invoiceId);
        })->name('billing.invoice.download');

        // ── Courses ───────────────────────────────────────────────────────
        Route::resource('courses', CourseController::class)
            ->only(['index', 'show'])
            ->middleware('paused');

        Route::post('/courses/{video}/progress', [CourseController::class, 'progress'])
            ->middleware(['paused', 'throttle:60,1'])
            ->name('courses.progress');

        Route::get('/courses#{category?}', [CourseController::class, 'categoryVideo'])
            ->middleware('paused')
            ->name('category.video');

        Route::get('/categories', [CourseController::class, 'categories'])
            ->middleware('paused')
            ->name('categories');

        // ── Progress ──────────────────────────────────────────────────────
        Route::get('/progression', [ProgressController::class, 'index'])
            ->name('progress');

        // ── Contact ───────────────────────────────────────────────────────
        Route::resource('/contacts', ContactController::class);

        // ── Payment history ───────────────────────────────────────────────
        Route::resource('/historique', HistoriqueController::class);
        Route::get('/download', [HistoriqueController::class, 'download'])
            ->name('download');

        // ── Blog ──────────────────────────────────────────────────────────
        Route::resource('/blogs', BlogController::class);
        Route::get('/read/{id?}', [BlogController::class, 'read'])
            ->name('blog.read');

        // ── Calendar ──────────────────────────────────────────────────────
        Route::get('/calendar',    [Calendar::class, 'index'])->name('calendar');
        Route::post('/calendar',   [Calendar::class, 'store'])->name('calendar.store');
        Route::put('/calendar/{calendar}',    [Calendar::class, 'update'])->name('calendar.update');
        Route::delete('/calendar/{calendar}', [Calendar::class, 'destroy'])->name('calendar.destroy');

        // ── Static pages ──────────────────────────────────────────────────
        Route::redirect('/help', '/mon-espace/faq')->name('help');
        Route::get('/faq', fn () => view('client.faq', ['groups' => app(\App\Services\SupportAssistant::class)->faq(auth()->user())]))->name('faq');
    });

require_once __DIR__ . '/jetstream.php';
