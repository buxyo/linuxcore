<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Log;


Route::get('/lang/{locale}', function ($locale) {
    // Validate if the locale is allowed
    if (in_array($locale, config('app.available_locales'))) {
        // Store the locale in the session
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

// Route::get('/lang/{locale}', function ($locale) {
//     if (in_array($locale, config('app.available_locales'))) {
//         session(['locale' => $locale]); // Save locale in the session
//         cookie()->queue(cookie('locale', $locale, env('COOKIE_LOCALE_DURATION', 60 * 24 * 30))); // Save locale in cookie
//     }
//     return redirect()->back();
// })->name('lang.switch');
#####################################################################################################
// Language switch route (add this at the top or bottom)
// Route::get('/lang/{locale}', function ($locale) {
//     if (in_array($locale, ['en', 'fr'])) {
//         session(['locale' => $locale]);
//     }
//     return redirect()->back();
// })->name('lang.switch');

// Public login routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (only if logged in)
Route::middleware(['auth'])->group(function () {
    Route::get('/', function () { return view('index'); });

    ### Drivers ###
    Route::get('/drivers', function () { return view('drivers'); })->name('drivers');
    Route::get('/newdriver', function () { return view('newdriver'); })->name('newdriver');
});
