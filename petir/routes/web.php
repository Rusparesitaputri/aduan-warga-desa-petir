<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

use App\Models\User;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [ProfileController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| GOOGLE LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/auth/google', function () {

    return Socialite::driver('google')
        ->scopes(['openid', 'profile', 'email'])
        ->with(['prompt' => 'select_account'])
        ->stateless()
        ->redirect();

})->name('google.login');

Route::get('/auth/google/callback', function () {

    $googleUser = Socialite::driver('google')
        ->stateless()
        ->user();

    $user = User::updateOrCreate(
        [
            'email' => $googleUser->email
        ],
        [
            'name'      => $googleUser->name,
            'google_id' => $googleUser->id,
            'avatar'    => $googleUser->avatar,
            'password'  => Hash::make('google-login-password'),
        ]
    );

    Auth::login($user);

    /*
    |--------------------------------------------------------------------------
    | REDIRECT BERDASARKAN ROLE
    |--------------------------------------------------------------------------
    */

    if ($user->role === 'admin') {

        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('dashboard');

})->name('google.callback');

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [ReportController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | REPORTS
    |--------------------------------------------------------------------------
    */

    Route::get('/report/create', [ReportController::class, 'create'])
        ->name('reports.create');

    Route::post('/report/store', [ReportController::class, 'store'])
        ->name('reports.store');

    Route::get('/reports/{id}', [ReportController::class, 'show'])
        ->name('reports.show');

    Route::get('/reports/{id}/pdf', [ReportController::class, 'downloadPdf'])
        ->name('reports.pdf');

    Route::get('/my-reports', [ReportController::class, 'myReports'])
        ->name('reports.me');

    Route::get('/report/{id}/edit', [ReportController::class, 'edit'])
        ->name('reports.edit');

    Route::put('/report/{id}', [ReportController::class, 'update'])
        ->name('reports.update');

    Route::delete('/report/{id}', [ReportController::class, 'destroy'])
        ->name('reports.destroy');

    /*
    |--------------------------------------------------------------------------
    | COMMENTS
    |--------------------------------------------------------------------------
    */

    Route::post('/report/{id}/comment', [CommentController::class, 'store'])
        ->name('report.comment');

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    Route::get('/notifications', [ReportController::class, 'notifications'])
        ->name('notifications');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');

    Route::get('/profile/account', function () {
        return view('profile.account');
    })->name('profile.account');

    Route::post('/profile/update', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/profile/password', [ProfileController::class, 'password'])
        ->name('profile.password');

    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('password.update');

});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/report/{id}', [AdminController::class, 'show'])
        ->name('admin.report.show');

    Route::put('/admin/report/{id}/status', [AdminController::class, 'updateStatus'])
        ->name('admin.report.status');

    Route::delete('/admin/report/{id}', [AdminController::class, 'destroy'])
        ->name('admin.report.delete');

    Route::get('/admin/download', [AdminController::class, 'download'])
        ->name('admin.download');

});

/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');