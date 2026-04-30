<?php

use App\Http\Controllers\Client\BillingController;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/





Route::get('/', [\App\Http\Controllers\Public\HomePageController::class, 'index'])->name('home');
Route::get('/contactez-nous', [\App\Http\Controllers\Public\HomePageController::class, 'contact'])->name('contact');
Route::get('/qui-sommes-nous', [\App\Http\Controllers\Public\HomePageController::class, 'AboutUs'])->name('who-we-are');
Route::get('videos', [\App\Http\Controllers\Public\CoursesController::class, 'index'])->name('videos');


Route::get('auth/{provider}', [\App\Http\Controllers\Auth\SocialiteController::class, 'redirectTo'])->name('social.redirect');
Route::get('login/{facebook}/callback', [\App\Http\Controllers\Auth\SocialiteController::class, 'handleCallback']);

/*************************************************** CLIENT ************************************************************/
Route::middleware(['auth:sanctum', config('jetstream.auth_session')])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    // Route::get('/red', function () {
    //     return redirect()->route('dashboard.index');
    // })->name('dashboard');
    Route::get('/remerciement', [\App\Http\Controllers\Checkout::class, 'thankYou'])->name('thank.you');
    Route::resource('/checkout', \App\Http\Controllers\Checkout::class);
    Route::post('/checkout/paypal', [\App\Http\Controllers\Checkout::class, 'paypal'])->name('coupon.validate');
    Route::resource('complete', \App\Http\Controllers\Auth\completeProfileController::class);
});


Route::group(
    [
        'middleware' => ['auth:sanctum', config('jetstream.auth_session'), 'completeProfile', 'checkout'],
        'prefix' => 'dashboard',
        'as' => 'dashboard.',
    ],
    function () {
        Route::get('/',  [App\Http\Controllers\Client\CourseController::class, 'index'])->middleware('paused')->name('index');
        Route::resource('subscription', App\Http\Controllers\Client\Subscription::class);
        Route::delete('/cancel/{plan}', [App\Http\Controllers\Client\Subscription::class, 'cancel'])->name('cancel');
        Route::delete('/cancel/paypal/{plan}', [App\Http\Controllers\Client\Subscription::class, 'cancelPaypal'])->name('cancel.paypal');
        Route::put('/resume/{plan}', [App\Http\Controllers\Client\Subscription::class, 'resume'])->name('resume');
        Route::resource('courses',  App\Http\Controllers\Client\CourseController::class)->middleware('paused');
        Route::get('/courses#{category?}', [App\Http\Controllers\Client\CourseController::class, 'categoryVideo'])->name('category.video')->middleware('paused');
        Route::get('/categories', [App\Http\Controllers\Client\CourseController::class, 'categories'])->name('categories')->middleware('paused');
        //Route::get('rateVideo', [App\Http\Controllers\VideoController::class, 'rateVideo'])->name('courses.rateVideo');

        Route::resource('/contacts',  App\Http\Controllers\Client\ContactController::class);
        Route::resource('/historique',  App\Http\Controllers\Client\HistoriqueController::class);
        Route::get('/download', [App\Http\Controllers\Client\HistoriqueController::class, 'download'])->name('download');

        Route::resource('/blogs',  App\Http\Controllers\Client\BlogController::class);
        Route::get('/read/{id?}', [App\Http\Controllers\Client\BlogController::class, 'read'])->name('blog.read');
        Route::get('/calendar', [App\Http\Controllers\Client\Calendar::class, 'index'])->name('calendar');
        Route::post('/calendar', [App\Http\Controllers\Client\Calendar::class, 'store'])->name('calendar.store');
        // add inside your dashboard route group
        Route::put('calendar/{calendar}',  [App\Http\Controllers\Client\Calendar::class, 'update'])->name('calendar.update');
        Route::delete('calendar/{calendar}', [App\Http\Controllers\Client\Calendar::class, 'destroy'])->name('calendar.destroy');
        Route::resource('billing', BillingController::class);
        Route::get('/billing/billing/{invoice}', function (Request $request, $invoiceId) {
            return $request->user()->downloadInvoice($invoiceId);
        });
        Route::view('/terms', 'client/terms')->name('terms');
        Route::view('/privacy', 'client/privacy')->name('privacy');
        Route::view('/help', 'client/help')->name('help');
        Route::view('/faq', 'client/faq')->name('faq');

        //  Route::get('/messages', [App\Http\Controllers\client\MessageController::class, 'index'])->name('messages');

    }

);

require_once __DIR__ . '/jetstream.php';
